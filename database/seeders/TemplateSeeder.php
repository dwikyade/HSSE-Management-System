<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\InspectionAsset;
use App\Models\InspectionTemplate;
use App\Models\InspectionType;
use App\Models\PermitFormTemplate;
use App\Models\PermitType;
use App\Models\PpeItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@hsse.test')->first();

        // 1. Permit Types & Templates (Addendum v1.1 Section 18 & 19)
        $permitDefs = [
            [
                'code' => 'general',
                'name' => 'Ijin Kerja Umum (General Permit)',
                'category' => 'general',
                'requires_gas_test' => false,
                'doc' => 'HSSE.013.TRD.00',
                'title' => 'Form Ijin Kerja – Bilingual',
                'sections' => [],
                'checklists' => [
                    ['GEN-01', 'Apakah area kerja aman dari bahaya listrik tegangan tinggi dan telah dilakukan isolasi/LOTO?'],
                    ['GEN-02', 'Apakah jalur perpipaan/peralatan telah di-depressurize dan bebas bahan mudah terbakar?'],
                    ['GEN-03', 'Apakah Risk Assessment / JSA telah disusun dan di-briefing-kan kepada seluruh pekerja?'],
                    ['GEN-04', 'Apakah peralatan pencegahan kebakaran (APAR) tersedia di lokasi?'],
                ],
            ],
            [
                'code' => 'hot_work',
                'name' => 'Ijin Kerja Panas (Hot Work)',
                'category' => 'special',
                'requires_gas_test' => false,
                'doc' => 'HSSE.014.TRD.00',
                'title' => 'Form Ijin Kerja Panas',
                'sections' => [
                    ['code' => 'hw_fire', 'title' => 'Pengendalian Fire Watch', 'fields' => [
                        ['fire_watch_name', 'Nama Petugas Fire Watch', 'text', true],
                        ['post_work_check_time', 'Waktu Pemeriksaan Akhir Pascapekerjaan', 'text', false],
                    ]],
                ],
                'checklists' => [
                    ['HW-01', 'Area kerja bebas dari bahan mudah terbakar dalam radius aman?'],
                    ['HW-02', 'Fire blanket dan APAR tersedia serta siap digunakan?'],
                    ['HW-03', 'Petugas Fire Watch telah ditunjuk dan memahami tugasnya?'],
                ],
            ],
            [
                'code' => 'painting',
                'name' => 'Ijin Kerja Pengecatan (Painting)',
                'category' => 'special',
                'requires_gas_test' => false,
                'doc' => 'HSSE.016.TRD.00',
                'title' => 'Form Ijin Kerja Pengecatan',
                'sections' => [
                    ['code' => 'pt_env', 'title' => 'Pengendalian Ventilasi & Bahan Kimia', 'fields' => [
                        ['ventilation_method', 'Metode Ventilasi Area Kerja', 'text', true],
                        ['msds_available', 'MSDS Cat/Thinner Tersedia (Ya/Tidak)', 'text', true],
                    ]],
                ],
                'checklists' => [
                    ['PT-01', 'Ventilasi memadai untuk mencegah akumulasi uap cat/thinner?'],
                    ['PT-02', 'Pekerja menggunakan respirator cartridge yang sesuai?'],
                ],
            ],
            [
                'code' => 'confined_space',
                'name' => 'Ijin Memasuki Ruang Terbatas (Confined Space)',
                'category' => 'special',
                'requires_gas_test' => true,
                'doc' => 'HSSE.015.TRD.00',
                'title' => 'Form Ijin Memasuki Ruang Terbatas',
                'sections' => [
                    ['code' => 'cs_info', 'title' => 'Informasi Ruang Terbatas & Petugas', 'fields' => [
                        ['space_identity', 'Identitas / Nama Ruang Terbatas', 'text', true],
                        ['standby_attendant', 'Nama Petugas Jaga (Standby Attendant)', 'text', true],
                        ['rescue_plan', 'Rencana Penyelamatan & Komunikasi', 'text', true],
                    ]],
                ],
                'checklists' => [
                    ['CS-01', 'Isolasi sumber energi/material (LOTO/Blinding) telah terpasang?'],
                    ['CS-02', 'Ventilasi paksa (blower) telah dioperasikan dan diuji?'],
                    ['CS-03', 'Pengukuran gas awal (O2, LEL, CO, H2S) telah dilakukan dan aman?'],
                    ['CS-04', 'Petugas jaga (Standby Attendant) dan peralatan rescue siap di akses masuk?'],
                ],
            ],
            [
                'code' => 'working_at_height',
                'name' => 'Ijin Bekerja di Ketinggian (Working at Height)',
                'category' => 'special',
                'requires_gas_test' => false,
                'doc' => 'HSSE.041.TRD.00',
                'title' => 'Form Ijin Bekerja Di Ketinggian',
                'sections' => [
                    ['code' => 'wah_info', 'title' => 'Perlengkapan & Akses Ketinggian', 'fields' => [
                        ['work_elevation', 'Ketinggian Kerja (meter)', 'text', true],
                        ['access_equipment', 'Alat Bantu (Scaffolding / Tangga / Platform)', 'text', true],
                    ]],
                ],
                'checklists' => [
                    ['WAH-01', 'Area di bawah pekerjaan telah dibatasi barikade dan rambu peringatan?'],
                    ['WAH-02', 'Full body harness, double lanyard, dan lifeline dalam kondisi baik?'],
                    ['WAH-03', 'Scaffolding/platform memiliki guard rail, toe board, dan telah diinspeksi?'],
                ],
            ],
            [
                'code' => 'excavation',
                'name' => 'Ijin Kerja Penggalian (Excavation)',
                'category' => 'special',
                'requires_gas_test' => false,
                'doc' => 'HSSE.041.TRD.00-EXC',
                'title' => 'Form Ijin Kerja Excavation',
                'sections' => [
                    ['code' => 'exc_info', 'title' => 'Informasi Penggalian', 'fields' => [
                        ['excavation_depth', 'Kedalaman Galian (meter)', 'text', true],
                        ['operator_sio', 'Nomor SIO Operator Alat Berat', 'text', false],
                    ]],
                ],
                'checklists' => [
                    ['EXC-01', 'Validitas SIO operator alat berat telah diperiksa?'],
                    ['EXC-02', 'Potensi bahaya utilitas bawah tanah (kabel/pipa) telah diperiksa?'],
                    ['EXC-03', 'Rambu peringatan dan keamanan akses menuju area galian tersedia?'],
                ],
            ],
        ];

        foreach ($permitDefs as $def) {
            $pt = PermitType::firstOrCreate(['code' => $def['code']], [
                'name' => $def['name'],
                'category' => $def['category'],
                'requires_gas_test' => $def['requires_gas_test'],
                'gas_interval_minutes' => 120,
            ]);

            $tpl = PermitFormTemplate::firstOrCreate(['document_number' => $def['doc']], [
                'permit_type_id' => $pt->id,
                'revision' => '00',
                'title' => $def['title'],
                'source_document' => $def['doc'],
                'is_active' => true,
                'created_by' => $admin?->id,
            ]);

            foreach ($def['sections'] as $sIdx => $sec) {
                $section = $tpl->sections()->firstOrCreate(['code' => $sec['code']], [
                    'title' => $sec['title'],
                    'sort_order' => $sIdx + 1,
                ]);
                foreach ($sec['fields'] as $fIdx => $f) {
                    $section->fields()->firstOrCreate(['field_key' => $f[0]], [
                        'label' => $f[1],
                        'field_type' => $f[2],
                        'is_required' => $f[3],
                        'sort_order' => $fIdx + 1,
                    ]);
                }
            }

            foreach ($def['checklists'] as $cIdx => $chk) {
                $tpl->checklistItems()->firstOrCreate(['item_code' => $chk[0]], [
                    'question_text' => $chk[1],
                    'allow_na' => true,
                    'block_on_no' => true,
                    'sort_order' => $cIdx + 1,
                ]);
            }
        }

        // 2. Inspection Types & Templates (Addendum v1.1 Section 22)
        $inspDefs = [
            ['forklift', 'Inspeksi Forklift', 'equipment', true, '005.HSSE-46.TRD', 'mingguan', [
                ['FL-01', 'Kondisi ban dan tekanan angin baik'],
                ['FL-02', 'Mast, roller, rantai, carriage, dan backrest berfungsi normal'],
                ['FL-03', 'Fork tidak retak/bengkok dan pengunci terpasang'],
                ['FL-04', 'Tempat duduk, seat belt, klakson, back-up alarm, dan flashing light berfungsi'],
            ]],
            ['crane', 'Inspeksi Crane / Gantry Crane', 'equipment', true, '005.HSSE-47.TRD', 'bulanan', [
                ['CR-01', 'Motor penggerak, brake motor, dan hoist berfungsi normal'],
                ['CR-02', 'Hook dan safety latch dalam kondisi baik tanpa deformasi'],
                ['CR-03', 'Wire rope bebas kinking/putus kawat dan rel traveling bersih'],
            ]],
            ['excavator', 'Inspeksi Excavator', 'equipment', true, '005.HSSE-48TRD', 'bulanan', [
                ['EX-01', 'Penutup mesin/bagian berputar terpasang dan tidak ada kebocoran oli'],
                ['EX-02', 'Track frame, crawler belt, boom, arm, dan silinder hidrolik baik'],
                ['EX-03', 'Bucket/cutter pin, gigi, kaca spion, lampu indikator, dan wiper berfungsi'],
            ]],
            ['wire_rope', 'Inspeksi Wire Rope', 'equipment', false, '005.HSSE-45.TRD', 'bulanan', [
                ['WR-01', 'Tidak ada kawat putus melebihi batas standar dan bebas korosi berat'],
                ['WR-02', 'Thimble, ferrule, dan shackle pengikat dalam kondisi baik'],
            ]],
            ['web_sling', 'Inspeksi Web Sling', 'equipment', false, '005.HSSE-13.TRD', 'bulanan', [
                ['WS-01', 'Tag kapasitas (SWL) terbaca jelas dan jahitan tidak terkelupas'],
                ['WS-02', 'Tidak ada sayatan, sobekan, atau kerusakan akibat bahan kimia/panas'],
            ]],
            ['apar', 'Inspeksi APAR', 'facility', false, 'HSSE-APAR-01', 'bulanan', [
                ['AP-01', 'Jarum pressure gauge berada di zona hijau'],
                ['AP-02', 'Pin pengaman dan segel utuh, selang/nozzle tidak tersumbat'],
                ['AP-03', 'Akses menuju APAR tidak terhalang dan kartu inspeksi terpasang'],
            ]],
            ['p3k', 'Inspeksi Kotak P3K', 'facility', false, 'HSSE-P3K-01', 'bulanan', [
                ['PK-01', 'Isi kotak P3K lengkap sesuai daftar standar'],
                ['PK-02', 'Tidak ada obat/perban yang kedaluwarsa'],
            ]],
        ];

        $area1 = Area::first();
        foreach ($inspDefs as $d) {
            $type = InspectionType::firstOrCreate(['code' => $d[0]], [
                'name' => $d[1],
                'category' => $d[2],
                'requires_sio' => $d[3],
            ]);
            $tpl = InspectionTemplate::firstOrCreate(['document_number' => $d[4]], [
                'inspection_type_id' => $type->id,
                'frequency' => $d[5],
                'title' => $d[1],
                'source_document' => $d[4],
                'is_active' => true,
                'created_by' => $admin?->id,
            ]);
            foreach ($d[6] as $idx => $item) {
                $tpl->items()->firstOrCreate(['item_code' => $item[0]], [
                    'item_description' => $item[1],
                    'allowed_options' => ['Sesuai', 'Tidak Sesuai', 'Tidak Berlaku'],
                    'sort_order' => $idx + 1,
                ]);
            }

            InspectionAsset::firstOrCreate(['asset_code' => 'AST-' . strtoupper($d[0]) . '-01'], [
                'inspection_type_id' => $type->id,
                'area_id' => $area1?->id,
                'name' => $d[1] . ' Unit #01',
                'location_detail' => 'Area Utama',
            ]);
        }

        // 3. Initial PPE Items
        $ppeList = [
            ['PPE-HLM-01', 'Safety Helmet Putih/Kuning', 'head', 'pcs', 10, 50],
            ['PPE-SHS-01', 'Safety Shoes Steel Toe', 'foot', 'pasang', 5, 25],
            ['PPE-FBH-01', 'Full Body Harness Double Lanyard', 'fall_protection', 'set', 3, 12],
            ['PPE-GLV-01', 'Sarung Tangan Las Kulit', 'hand', 'pasang', 10, 30],
            ['PPE-RSP-01', 'Respirator Half Mask Cartridge', 'respiratory', 'pcs', 5, 15],
        ];
        foreach ($ppeList as $p) {
            $item = PpeItem::firstOrCreate(['code' => $p[0]], [
                'name' => $p[1],
                'category' => $p[2],
                'unit' => $p[3],
                'minimum_stock' => $p[4],
                'current_stock' => $p[5],
            ]);
            if ($item->stockTransactions()->count() === 0 && $admin) {
                $item->stockTransactions()->create([
                    'transaction_type' => 'in',
                    'quantity' => $p[5],
                    'balance_after' => $p[5],
                    'reference_type' => 'initial',
                    'notes' => 'Stok awal seeder',
                    'created_by' => $admin->id,
                ]);
            }
        }
    }
}
