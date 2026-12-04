<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Area;
use App\Models\Company;
use App\Models\Equipment;
use App\Models\Location;
use App\Models\Setting;
use App\Models\User;
use App\Models\Worker;
use App\Models\WorkerCertification;
use App\Models\WorkType;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class MasterDataController extends Controller
{
    public function companies(Request $request): View
    {
        $companies = Company::when($request->q, fn ($q, $s) => $q->where('name', 'like', "%{$s}%")->orWhere('code', 'like', "%{$s}%"))
            ->orderBy('name')->paginate(15)->withQueryString();
        return view('master.companies', compact('companies'));
    }

    public function storeCompany(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => 'required|string|max:50|unique:companies,code',
            'name' => 'required|string|max:255',
            'type' => 'required|in:internal,subcontractor',
            'pic_name' => 'nullable|string|max:255',
            'pic_phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
        ]);
        $company = Company::create($data);
        AuditLogService::log('master', 'create_company', "Menambahkan perusahaan {$company->name}", $company);
        return back()->with('success', 'Perusahaan berhasil ditambahkan.');
    }

    public function updateCompany(Request $request, Company $company): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:internal,subcontractor',
            'pic_name' => 'nullable|string|max:255',
            'pic_phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'is_active' => 'boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $company->update($data);
        AuditLogService::log('master', 'update_company', "Memperbarui perusahaan {$company->name}", $company);
        return back()->with('success', 'Perusahaan berhasil diperbarui.');
    }

    public function areas(): View
    {
        $areas = Area::with(['supervisor', 'locations'])->orderBy('name')->paginate(15);
        $supervisors = User::role(['SPV Area Kerja', 'Administrator', 'HSSE'])->orderBy('name')->get();
        return view('master.areas', compact('areas', 'supervisors'));
    }

    public function storeArea(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => 'required|string|max:50|unique:areas,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'spv_user_id' => 'nullable|exists:users,id',
        ]);
        $area = Area::create($data);
        AuditLogService::log('master', 'create_area', "Menambahkan area {$area->name}", $area);
        return back()->with('success', 'Area kerja berhasil ditambahkan.');
    }

    public function storeLocation(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'area_id' => 'required|exists:areas,id',
            'code' => 'required|string|max:50|unique:locations,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $loc = Location::create($data);
        AuditLogService::log('master', 'create_location', "Menambahkan lokasi {$loc->name}", $loc);
        return back()->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function workTypes(): View
    {
        $workTypes = WorkType::orderBy('name')->paginate(15);
        return view('master.work-types', compact('workTypes'));
    }

    public function storeWorkType(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => 'required|string|max:50|unique:work_types,code',
            'name' => 'required|string|max:255',
        ]);
        $data['requires_jsa'] = $request->boolean('requires_jsa');
        $data['requires_hira'] = $request->boolean('requires_hira');
        $data['requires_confined_space'] = $request->boolean('requires_confined_space');
        $data['requires_hot_work'] = $request->boolean('requires_hot_work');
        $data['requires_working_at_height'] = $request->boolean('requires_working_at_height');
        $data['requires_excavation'] = $request->boolean('requires_excavation');
        $data['requires_painting'] = $request->boolean('requires_painting');
        $wt = WorkType::create($data);
        AuditLogService::log('master', 'create_work_type', "Menambahkan jenis pekerjaan {$wt->name}", $wt);
        return back()->with('success', 'Jenis pekerjaan berhasil ditambahkan.');
    }

    public function workers(Request $request): View
    {
        $workers = Worker::with(['company', 'certifications'])
            ->when($request->company_id, fn ($q, $c) => $q->where('company_id', $c))
            ->when($request->q, fn ($q, $s) => $q->where('name', 'like', "%{$s}%")->orWhere('employee_id', 'like', "%{$s}%"))
            ->orderBy('name')->paginate(15)->withQueryString();
        $companies = Company::where('is_active', true)->orderBy('name')->get();
        return view('master.workers', compact('workers', 'companies'));
    }

    public function storeWorker(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'employee_id' => 'nullable|string|max:100',
            'name' => 'required|string|max:255',
            'position' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
        ]);
        $worker = Worker::create($data);
        AuditLogService::log('master', 'create_worker', "Menambahkan pekerja {$worker->name}", $worker);
        return back()->with('success', 'Data pekerja berhasil ditambahkan.');
    }

    public function storeWorkerCertification(Request $request, Worker $worker): RedirectResponse
    {
        $data = $request->validate([
            'certificate_type' => 'required|string|max:100',
            'certificate_number' => 'required|string|max:100',
            'issued_date' => 'nullable|date',
            'expiry_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);
        $cert = $worker->certifications()->create($data);
        AuditLogService::log('master', 'add_certification', "Menambahkan sertifikat {$cert->certificate_type} untuk {$worker->name}", $cert);
        return back()->with('success', 'Sertifikasi/SIO pekerja berhasil ditambahkan.');
    }

    public function equipment(Request $request): View
    {
        $equipment = Equipment::with(['company', 'area'])
            ->when($request->category, fn ($q, $c) => $q->where('category', $c))
            ->when($request->q, fn ($q, $s) => $q->where('name', 'like', "%{$s}%")->orWhere('code', 'like', "%{$s}%"))
            ->orderBy('name')->paginate(15)->withQueryString();
        $companies = Company::where('is_active', true)->orderBy('name')->get();
        $areas = Area::where('is_active', true)->orderBy('name')->get();
        return view('master.equipment', compact('equipment', 'companies', 'areas'));
    }

    public function storeEquipment(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => 'required|string|max:50|unique:equipment,code',
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:50',
            'company_id' => 'nullable|exists:companies,id',
            'area_id' => 'nullable|exists:areas,id',
            'brand_model' => 'nullable|string|max:255',
            'serial_number' => 'nullable|string|max:255',
            'capacity' => 'nullable|string|max:100',
            'status' => 'required|in:available,in_use,maintenance,retired',
        ]);
        $eq = Equipment::create($data);
        AuditLogService::log('master', 'create_equipment', "Menambahkan peralatan {$eq->name}", $eq);
        return back()->with('success', 'Peralatan berhasil ditambahkan.');
    }

    public function users(Request $request): View
    {
        $users = User::with(['roles', 'company', 'area'])
            ->when($request->q, fn ($q, $s) => $q->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%"))
            ->orderBy('name')->paginate(15)->withQueryString();
        $roles = Role::orderBy('name')->get();
        $companies = Company::where('is_active', true)->orderBy('name')->get();
        $areas = Area::where('is_active', true)->orderBy('name')->get();
        return view('master.users', compact('users', 'roles', 'companies', 'areas'));
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'company_id' => 'nullable|exists:companies,id',
            'area_id' => 'nullable|exists:areas,id',
            'phone' => 'nullable|string|max:50',
            'position' => 'nullable|string|max:255',
            'roles' => 'required|array|min:1',
            'roles.*' => 'exists:roles,name',
        ]);
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'company_id' => $data['company_id'] ?? null,
            'area_id' => $data['area_id'] ?? null,
            'phone' => $data['phone'] ?? null,
            'position' => $data['position'] ?? null,
            'is_active' => true,
        ]);
        $user->syncRoles($data['roles']);
        AuditLogService::log('master', 'create_user', "Menambahkan pengguna {$user->name}", $user);
        return back()->with('success', 'Akun pengguna berhasil dibuat.');
    }

    public function updateUserRoles(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'roles' => 'required|array|min:1',
            'roles.*' => 'exists:roles,name',
            'is_active' => 'boolean',
        ]);
        $oldRoles = $user->getRoleNames()->toArray();
        $user->syncRoles($data['roles']);
        $user->update(['is_active' => $request->boolean('is_active')]);
        AuditLogService::log('master', 'update_user', "Memperbarui role/status {$user->name}", $user, ['roles' => $oldRoles], ['roles' => $data['roles']]);
        return back()->with('success', 'Hak akses pengguna berhasil diperbarui.');
    }

    public function settings(): View
    {
        $settings = Setting::orderBy('group')->orderBy('key')->get()->groupBy('group');
        return view('master.settings', compact('settings'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $values = $request->input('settings', []);
        foreach ($values as $key => $val) {
            Setting::setValue($key, $val);
        }
        AuditLogService::log('master', 'update_settings', 'Memperbarui konfigurasi sistem HSSE', null, null, $values);
        return back()->with('success', 'Pengaturan sistem berhasil disimpan.');
    }

    public function activityLogs(Request $request): View
    {
        $logs = ActivityLog::with('user')
            ->when($request->module, fn ($q, $m) => $q->where('module', $m))
            ->when($request->q, fn ($q, $s) => $q->where('description', 'like', "%{$s}%"))
            ->orderByDesc('created_at')->paginate(25)->withQueryString();
        return view('master.activity-logs', compact('logs'));
    }
}
