<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\Company;
use App\Models\Equipment;
use App\Models\Location;
use App\Models\RiskMatrix;
use App\Models\Setting;
use App\Models\User;
use App\Models\Worker;
use App\Models\WorkType;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $internal = Company::firstOrCreate(['code' => 'INT-01'], [
            'name' => 'PT Utama Energi Nusantara',
            'type' => 'internal',
            'pic_name' => 'Budi Santoso',
            'pic_phone' => '081234567890',
        ]);

        $vendor = Company::firstOrCreate(['code' => 'SUB-01'], [
            'name' => 'PT Mitra Karya Konstruksi',
            'type' => 'subcontractor',
            'pic_name' => 'Ahmad Fauzi',
            'pic_phone' => '081298765432',
        ]);

        User::where('email', 'vendor@hsse.test')->update(['company_id' => $vendor->id]);

        $spv = User::where('email', 'spv@hsse.test')->first();
        $area1 = Area::firstOrCreate(['code' => 'AREA-PROD'], ['name' => 'Area Produksi & Tangki', 'spv_user_id' => $spv?->id]);
        $area2 = Area::firstOrCreate(['code' => 'AREA-WH'], ['name' => 'Area Gudang & Logistik', 'spv_user_id' => $spv?->id]);

        Location::firstOrCreate(['code' => 'LOC-T1'], ['area_id' => $area1->id, 'name' => 'Tangki Penyimpanan T-01']);
        Location::firstOrCreate(['code' => 'LOC-WH1'], ['area_id' => $area2->id, 'name' => 'Gudang Material Utama']);

        WorkType::firstOrCreate(['code' => 'WT-HOT'], ['name' => 'Pengelasan / Pekerjaan Panas', 'requires_jsa' => true, 'requires_hira' => true, 'requires_hot_work' => true]);
        WorkType::firstOrCreate(['code' => 'WT-CS'], ['name' => 'Pembersihan Tangki (Ruang Terbatas)', 'requires_jsa' => true, 'requires_hira' => true, 'requires_confined_space' => true]);
        WorkType::firstOrCreate(['code' => 'WT-WAH'], ['name' => 'Pekerjaan di Ketinggian (>1.8m)', 'requires_jsa' => true, 'requires_hira' => true, 'requires_working_at_height' => true]);
        WorkType::firstOrCreate(['code' => 'WT-GEN'], ['name' => 'Pemeliharaan Umum', 'requires_jsa' => true, 'requires_hira' => false]);

        $w1 = Worker::firstOrCreate(['employee_id' => 'MK-001'], ['company_id' => $vendor->id, 'name' => 'Slamet Riyadi', 'position' => 'Welder']);
        $w2 = Worker::firstOrCreate(['employee_id' => 'MK-002'], ['company_id' => $vendor->id, 'name' => 'Agus Salim', 'position' => 'Operator Forklift']);
        $w2->certifications()->firstOrCreate(['certificate_number' => 'SIO-FL-2026-001'], [
            'certificate_type' => 'SIO Forklift Kelas II',
            'issued_date' => '2025-01-15',
            'expiry_date' => '2027-01-15',
        ]);

        Equipment::firstOrCreate(['code' => 'EQ-FL-01'], ['company_id' => $internal->id, 'area_id' => $area2->id, 'name' => 'Forklift Toyota 3 Ton', 'category' => 'forklift', 'brand_model' => 'Toyota 8FD30', 'serial_number' => 'TY-88912', 'capacity' => '3 Ton']);
        Equipment::firstOrCreate(['code' => 'EQ-GD-01'], ['company_id' => $internal->id, 'area_id' => $area1->id, 'name' => 'MultiGas Detector Honeywell', 'category' => 'gas_detector', 'brand_model' => 'BW MicroClip XL', 'serial_number' => 'HW-44120']);

        $settings = [
            ['group' => 'permit', 'key' => 'permit_h_minus_days', 'value' => '1', 'type' => 'integer', 'label' => 'Batas Pengajuan Permit (H-n hari)', 'description' => 'Konfigurasi pengajuan maksimal H-1 sebelum pekerjaan'],
            ['group' => 'permit', 'key' => 'spv_mandatory_approval', 'value' => '1', 'type' => 'boolean', 'label' => 'SPV Area Wajib Approval', 'description' => '1 = SPV harus approve sebelum Aktif'],
            ['group' => 'gas', 'key' => 'gas_o2_min', 'value' => '19.5', 'type' => 'string', 'label' => 'Ambang Minimum O2 (%)', 'description' => 'Batas bawah aman oksigen'],
            ['group' => 'gas', 'key' => 'gas_o2_max', 'value' => '23.5', 'type' => 'string', 'label' => 'Ambang Maksimum O2 (%)', 'description' => 'Batas atas aman oksigen'],
            ['group' => 'gas', 'key' => 'gas_lel_max', 'value' => '10', 'type' => 'string', 'label' => 'Ambang Maksimum LEL (%)', 'description' => 'Batas atas LEL'],
            ['group' => 'gas', 'key' => 'gas_co_max', 'value' => '25', 'type' => 'string', 'label' => 'Ambang Maksimum CO (ppm)', 'description' => 'Batas atas Karbon Monoksida'],
            ['group' => 'gas', 'key' => 'gas_h2s_max', 'value' => '10', 'type' => 'string', 'label' => 'Ambang Maksimum H2S (ppm)', 'description' => 'Batas atas Hidrogen Sulfida'],
        ];
        foreach ($settings as $s) {
            Setting::firstOrCreate(['key' => $s['key']], $s);
        }

        RiskMatrix::firstOrCreate(['version' => '1.0'], [
            'name' => 'Matriks Risiko Standar HSSE 5x5',
            'likelihood_levels' => [1 => 'Sangat Jarang', 2 => 'Jarang', 3 => 'Mungkin', 4 => 'Sering', 5 => 'Sangat Sering'],
            'severity_levels' => [1 => 'Tidak Signifikan', 2 => 'Ringan', 3 => 'Sedang', 4 => 'Berat', 5 => 'Katastropik'],
            'matrix_rules' => [
                ['min' => 1, 'max' => 4, 'level' => 'Low'],
                ['min' => 5, 'max' => 9, 'level' => 'Medium'],
                ['min' => 10, 'max' => 15, 'level' => 'High'],
                ['min' => 16, 'max' => 25, 'level' => 'Extreme'],
            ],
            'is_active' => true,
        ]);
    }
}
