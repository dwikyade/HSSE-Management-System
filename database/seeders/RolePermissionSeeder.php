<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'daily_work_plan.view', 'daily_work_plan.create',
            'manpower.view',
            'permit.view', 'permit.create', 'permit.review_hsse', 'permit.approve_spv', 'permit.gas_reading', 'permit.close',
            'jsa.view', 'jsa.create', 'jsa.review',
            'hira.view', 'hira.create', 'hira.review',
            'inspection.view', 'inspection.create',
            'finding.view', 'finding.update_progress', 'finding.verify',
            'observation.view', 'observation.review',
            'activity.view', 'activity.create',
            'ppe.view', 'ppe.request', 'ppe.manage',
            'master.view', 'master.manage',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        $admin = Role::firstOrCreate(['name' => 'Administrator']);
        $admin->syncPermissions($permissions);

        $hsse = Role::firstOrCreate(['name' => 'HSSE']);
        $hsse->syncPermissions($permissions);

        $spv = Role::firstOrCreate(['name' => 'SPV Area Kerja']);
        $spv->syncPermissions([
            'daily_work_plan.view', 'daily_work_plan.create',
            'manpower.view',
            'permit.view', 'permit.approve_spv', 'permit.gas_reading',
            'jsa.view', 'hira.view',
            'inspection.view', 'finding.view', 'finding.update_progress',
            'observation.view', 'activity.view', 'ppe.view', 'ppe.request',
        ]);

        $applicant = Role::firstOrCreate(['name' => 'Pemohon / Subkontraktor']);
        $applicant->syncPermissions([
            'permit.view', 'permit.create', 'permit.gas_reading',
            'jsa.view', 'jsa.create',
            'hira.view', 'hira.create',
            'ppe.view', 'ppe.request',
        ]);

        $inspector = Role::firstOrCreate(['name' => 'Petugas Inspeksi']);
        $inspector->syncPermissions([
            'inspection.view', 'inspection.create',
            'finding.view', 'finding.update_progress',
            'ppe.view',
        ]);

        $picCa = Role::firstOrCreate(['name' => 'PIC Corrective Action']);
        $picCa->syncPermissions(['finding.view', 'finding.update_progress']);

        $warehouse = Role::firstOrCreate(['name' => 'Petugas Gudang / APD']);
        $warehouse->syncPermissions(['ppe.view', 'ppe.request', 'ppe.manage']);

        $users = [
            ['name' => 'Admin HSSE System', 'email' => 'admin@hsse.test', 'role' => 'Administrator', 'position' => 'System Administrator'],
            ['name' => 'Budi Santoso (HSSE Officer)', 'email' => 'hsse@hsse.test', 'role' => 'HSSE', 'position' => 'HSSE Officer'],
            ['name' => 'Andi Wijaya (SPV Area)', 'email' => 'spv@hsse.test', 'role' => 'SPV Area Kerja', 'position' => 'Supervisor Area'],
            ['name' => 'PT Mitra Karya (Subkontraktor)', 'email' => 'vendor@hsse.test', 'role' => 'Pemohon / Subkontraktor', 'position' => 'Site Coordinator'],
            ['name' => 'Rudi Hartono (Inspector)', 'email' => 'inspector@hsse.test', 'role' => 'Petugas Inspeksi', 'position' => 'Equipment Inspector'],
            ['name' => 'Dedi Kurniawan (PIC CA)', 'email' => 'pic@hsse.test', 'role' => 'PIC Corrective Action', 'position' => 'Maintenance Lead'],
            ['name' => 'Siti Rahma (Gudang APD)', 'email' => 'gudang@hsse.test', 'role' => 'Petugas Gudang / APD', 'position' => 'Warehouse Staff'],
        ];

        foreach ($users as $u) {
            $user = User::updateOrCreate(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'password' => Hash::make('password'),
                    'position' => $u['position'],
                    'is_active' => true,
                ]
            );
            $user->syncRoles([$u['role']]);
        }
    }
}
