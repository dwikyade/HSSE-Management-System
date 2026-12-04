<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AllRolesAndRoutesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_seven_roles_can_login_and_access_dashboard(): void
    {
        $emails = [
            'admin@hsse.test',
            'hsse@hsse.test',
            'spv@hsse.test',
            'vendor@hsse.test',
            'inspector@hsse.test',
            'pic@hsse.test',
            'gudang@hsse.test',
        ];

        foreach ($emails as $email) {
            $response = $this->post('/login', [
                'email' => $email,
                'password' => 'password',
            ]);

            $response->assertRedirect('/');
            $this->get('/')->assertStatus(200);
            $this->post('/logout')->assertRedirect('/login');
        }
    }

    public function test_all_module_get_routes_work_for_admin_and_hsse(): void
    {
        $hsse = User::where('email', 'hsse@hsse.test')->first();
        $admin = User::where('email', 'admin@hsse.test')->first();

        $hsseRoutes = [
            '/',
            '/notifications',
            '/daily-work-plans',
            '/manpower',
            '/hiras',
            '/hiras/create',
            '/jsas',
            '/jsas/create',
            '/permits',
            '/permits/create',
            '/inspections',
            '/inspections/create',
            '/findings',
            '/observations',
            '/safety-activities',
            '/safety-activities/create',
            '/ppe',
            '/master/companies',
            '/master/areas',
            '/master/work-types',
            '/master/workers',
            '/master/equipment',
            '/permits/' . \App\Models\Permit::first()->id,
            '/hiras/' . \App\Models\Hira::first()->id,
            '/jsas/' . \App\Models\Jsa::first()->id,
            '/inspections/' . \App\Models\Inspection::first()->id,
            '/findings/' . \App\Models\Finding::first()->id,
            '/observations/' . \App\Models\SafetyObservation::first()->id,
            '/safety-activities/' . \App\Models\SafetyActivity::first()->id,
        ];

        foreach ($hsseRoutes as $uri) {
            $this->actingAs($hsse)->get($uri)->assertStatus(200);
        }

        $adminRoutes = [
            '/master/users',
            '/master/settings',
            '/master/activity-logs',
        ];

        foreach ($adminRoutes as $uri) {
            $this->actingAs($admin)->get($uri)->assertStatus(200);
        }
    }

    public function test_api_endpoints_are_connected_and_authenticated(): void
    {
        $this->getJson('/api/health')->assertStatus(200)->assertJson(['status' => 'ok']);
        $this->getJson('/api/observations/track/OBS-DEMO01')->assertStatus(200)->assertJson(['tracking_code' => 'OBS-DEMO01']);

        $login = $this->postJson('/api/login', [
            'email' => 'hsse@hsse.test',
            'password' => 'password',
        ])->assertStatus(200);

        $token = $login->json('token');
        $this->withToken($token)->getJson('/api/dashboard/summary')->assertStatus(200)->assertJsonStructure([
            'active_permits', 'pending_permits', 'open_findings', 'new_observations', 'low_stock_ppe',
        ]);
        $this->withToken($token)->getJson('/api/permits')->assertStatus(200);
        $this->withToken($token)->getJson('/api/inspections')->assertStatus(200);
        $this->withToken($token)->getJson('/api/findings')->assertStatus(200);
        $this->withToken($token)->getJson('/api/ppe/items')->assertStatus(200);

        $hsse = User::where('email', 'hsse@hsse.test')->first();
        $this->actingAs($hsse)->get('/export/permits')->assertStatus(200);
        $this->actingAs($hsse)->get('/export/inspections')->assertStatus(200);
        $this->actingAs($hsse)->get('/export/findings')->assertStatus(200);
        $this->actingAs($hsse)->get('/export/ppe')->assertStatus(200);
    }
}
