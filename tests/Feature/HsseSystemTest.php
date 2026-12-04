<?php

namespace Tests\Feature;

use App\Models\Area;
use App\Models\Company;
use App\Models\Hira;
use App\Models\InspectionTemplate;
use App\Models\InspectionType;
use App\Models\Jsa;
use App\Models\Permit;
use App\Models\PermitType;
use App\Models\PpeItem;
use App\Models\PpeRequest;
use App\Models\SafetyObservation;
use App\Models\User;
use App\Models\Worker;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HsseSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_unauthenticated_user_redirected_and_rbac_enforced(): void
    {
        $this->get('/')->assertRedirect('/login');

        $vendor = User::where('email', 'vendor@hsse.test')->first();
        $this->actingAs($vendor)->get('/')->assertStatus(200);
        $this->actingAs($vendor)->get('/master/users')->assertStatus(403);
    }

    public function test_hira_jsa_permit_workflow_pdf_and_dwp_manpower_integration(): void
    {
        $vendor = User::where('email', 'vendor@hsse.test')->first();
        $hsse = User::where('email', 'hsse@hsse.test')->first();
        $spv = User::where('email', 'spv@hsse.test')->first();
        $area = Area::first();
        $company = Company::where('type', 'subcontractor')->first();
        $worker = Worker::first();

        // 1. Create & Approve HIRA
        $this->actingAs($vendor)->post('/hiras', [
            'title' => 'HIRA Pengelasan Pipa',
            'area_id' => $area->id,
            'company_id' => $company->id,
            'submit_now' => 1,
            'items' => [[
                'activity' => 'Pengelasan',
                'hazard' => 'Percikan api',
                'impact' => 'Kebakaran',
                'initial_likelihood' => 4,
                'initial_severity' => 4,
                'control_type' => 'apd',
                'control_description' => 'APAR & Fire Blanket',
                'residual_likelihood' => 1,
                'residual_severity' => 2,
            ]],
        ])->assertRedirect();

        $hira = Hira::latest('id')->first();
        $this->assertEquals(16, $hira->items->first()->initial_risk_score);
        $this->assertEquals('Extreme', $hira->items->first()->initial_risk_level);

        $this->actingAs($hsse)->post("/hiras/{$hira->id}/review", ['decision' => 'approved'])->assertRedirect();
        $this->assertEquals('Disetujui', $hira->fresh()->status);

        // 2. Create & Approve JSA
        $this->actingAs($vendor)->post('/jsas', [
            'title' => 'JSA Pengelasan Pipa',
            'hira_id' => $hira->id,
            'area_id' => $area->id,
            'submit_now' => 1,
            'steps' => [[
                'step_description' => 'Persiapan area las',
                'hazard_description' => 'Material mudah terbakar',
                'risk_level' => 'High',
                'control_measure' => 'Singkirkan bahan mudah terbakar',
            ]],
        ])->assertRedirect();

        $jsa = Jsa::latest('id')->first();
        $this->actingAs($hsse)->post("/jsas/{$jsa->id}/review", ['decision' => 'approved'])->assertRedirect();
        $this->assertEquals('Disetujui', $jsa->fresh()->status);

        // 3. Create Permit (Confined Space) & verify PDF is blocked before approval (AC-04)
        $csType = PermitType::where('code', 'confined_space')->first();
        $this->actingAs($vendor)->post('/permits', [
            'permit_type_id' => $csType->id,
            'company_id' => $company->id,
            'area_id' => $area->id,
            'jsa_id' => $jsa->id,
            'hira_id' => $hira->id,
            'vendor_pic_name' => 'Ahmad Fauzi',
            'work_title' => 'Pembersihan Tangki T-01',
            'work_description' => 'Masuk ke dalam tangki untuk pembersihan',
            'start_date' => now()->toDateString(),
            'end_date' => now()->toDateString(),
            'worker_ids' => [$worker->id],
            'pic_declaration_accepted' => 1,
            'submit_now' => 1,
        ])->assertRedirect();

        $permit = Permit::latest('id')->first();
        $this->actingAs($vendor)->get("/permits/{$permit->id}/pdf")->assertStatus(403);

        // HSSE Review -> Menunggu SPV -> SPV Approve -> Aktif
        $this->actingAs($hsse)->post("/permits/{$permit->id}/review-hsse", ['decision' => 'approved'])->assertRedirect();
        $this->assertEquals('Menunggu SPV', $permit->fresh()->status);

        $this->actingAs($spv)->post("/permits/{$permit->id}/approve-spv", ['decision' => 'approved'])->assertRedirect();
        $this->assertEquals('Aktif', $permit->fresh()->status);

        // PDF downloadable after approval
        $this->actingAs($vendor)->get("/permits/{$permit->id}/pdf")->assertStatus(200);

        // Synced to Daily Work Plan & Manpower Monitoring
        $this->actingAs($hsse)->get('/daily-work-plans?date=' . now()->toDateString())->assertSee('Pembersihan Tangki T-01');
        $this->actingAs($hsse)->get('/manpower?date_from=' . now()->toDateString() . '&date_to=' . now()->toDateString())->assertSee($worker->name);

        // Unsafe gas reading triggers automatic Suspend (BR-06)
        $this->actingAs($hsse)->post("/permits/{$permit->id}/gas-readings", [
            'reading_phase' => 'periodic',
            'o2_percent' => 17.0, // Unsafe < 19.5%
            'lel_percent' => 15.0, // Unsafe > 10%
            'co_ppm' => 0,
            'h2s_ppm' => 0,
            'tester_name' => 'Budi Santoso',
        ])->assertRedirect();

        $this->assertEquals('Suspend', $permit->fresh()->status);
    }

    public function test_public_safety_observation_and_inspection_finding_flow(): void
    {
        // Public Safety Observation without login (AC-08)
        $this->get('/safety-observation/report')->assertStatus(200);
        $this->post('/safety-observation/report', [
            'category' => 'Kondisi Tidak Aman',
            'location_text' => 'Gudang B',
            'description' => 'Kabel listrik terkelupas di dekat pintu masuk.',
        ])->assertRedirect();

        $obs = SafetyObservation::first();
        $this->assertNotNull($obs);
        $this->get('/safety-observation/track?code=' . $obs->tracking_code)->assertSee($obs->tracking_code);

        // Inspection + Finding + CA Verification (AC-07, BR-10)
        $inspector = User::where('email', 'inspector@hsse.test')->first();
        $pic = User::where('email', 'pic@hsse.test')->first();
        $hsse = User::where('email', 'hsse@hsse.test')->first();
        $type = InspectionType::where('code', 'forklift')->first();
        $tpl = InspectionTemplate::where('inspection_type_id', $type->id)->first();
        $item = $tpl->items->first();

        $this->actingAs($inspector)->post('/inspections', [
            'inspection_type_id' => $type->id,
            'template_id' => $tpl->id,
            'inspection_date' => now()->toDateString(),
            'overall_result' => 'Tidak Layak',
            'results' => [$item->id => ['result' => 'Tidak Sesuai', 'notes' => 'Ban aus']],
            'create_finding' => 1,
            'finding_title' => 'Ban Forklift Aus',
            'finding_description' => 'Ban depan kiri forklift aus parah.',
            'finding_priority' => 'High',
            'ca_description' => 'Ganti ban depan forklift.',
            'ca_pic_user_id' => $pic->id,
            'ca_due_date' => now()->addDays(3)->toDateString(),
        ])->assertRedirect();

        $ca = \App\Models\CorrectiveAction::latest('id')->first();
        $this->actingAs($pic)->post("/corrective-actions/{$ca->id}/progress", [
            'status' => 'Submitted for Verification',
            'completion_notes' => 'Ban sudah diganti baru.',
        ])->assertRedirect();

        $this->actingAs($hsse)->post("/corrective-actions/{$ca->id}/verify", [
            'decision' => 'Closed',
            'verification_notes' => 'Terverifikasi baik.',
        ])->assertRedirect();

        $this->assertEquals('Closed', $ca->fresh()->status);
    }

    public function test_ppe_request_partial_fulfillment_and_stock_ledger(): void
    {
        $vendor = User::where('email', 'vendor@hsse.test')->first();
        $gudang = User::where('email', 'gudang@hsse.test')->first();
        $ppeItem = PpeItem::where('code', 'PPE-FBH-01')->first(); // current_stock = 12

        $this->actingAs($vendor)->post('/ppe/requests', [
            'ppe_item_id' => $ppeItem->id,
            'requested_qty' => 20, // Exceeds stock of 12
            'recipient_name' => 'Tim Ketinggian',
            'reason' => 'Proyek tangki',
        ])->assertRedirect();

        $req = PpeRequest::latest('id')->first();
        $this->actingAs($gudang)->post("/ppe/requests/{$req->id}/process", [
            'action' => 'approve_distribute',
        ])->assertRedirect();

        $this->assertEquals('Sebagian Terpenuhi', $req->fresh()->status);
        $this->assertEquals(0, $ppeItem->fresh()->current_stock);
        $this->assertEquals(8, $req->items->first()->fresh()->procurement_qty);
    }
}
