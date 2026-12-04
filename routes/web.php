<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DailyWorkPlanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\FindingController;
use App\Http\Controllers\HiraController;
use App\Http\Controllers\InspectionController;
use App\Http\Controllers\JsaController;
use App\Http\Controllers\ManpowerController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PermitController;
use App\Http\Controllers\PpeController;
use App\Http\Controllers\SafetyActivityController;
use App\Http\Controllers\SafetyObservationController;
use Illuminate\Support\Facades\Route;

// Public Safety Observation (No Login Required - BR-11)
Route::prefix('safety-observation')->group(function () {
    Route::get('/report', [SafetyObservationController::class, 'publicCreate'])->name('public.observation.create');
    Route::post('/report', [SafetyObservationController::class, 'publicStore'])
        ->middleware('throttle:5,1')
        ->name('public.observation.store');
    Route::get('/track', [SafetyObservationController::class, 'publicTrack'])->name('public.observation.track');
});

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Authenticated Internal Routes (BR-01, BR-02)
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    // CSV / Excel Exports
    Route::prefix('export')->group(function () {
        Route::get('/permits', [ExportController::class, 'permits'])->middleware('permission:permit.view')->name('export.permits');
        Route::get('/inspections', [ExportController::class, 'inspections'])->middleware('permission:inspection.view')->name('export.inspections');
        Route::get('/findings', [ExportController::class, 'findings'])->middleware('permission:finding.view')->name('export.findings');
        Route::get('/ppe', [ExportController::class, 'ppe'])->middleware('permission:ppe.view')->name('export.ppe');
    });

    // Daily Work Plan
    Route::middleware('permission:daily_work_plan.view')->group(function () {
        Route::get('/daily-work-plans', [DailyWorkPlanController::class, 'index'])->name('daily-work-plans.index');
        Route::post('/daily-work-plans', [DailyWorkPlanController::class, 'store'])->middleware('permission:daily_work_plan.create')->name('daily-work-plans.store');
        Route::patch('/daily-work-plans/items/{item}/status', [DailyWorkPlanController::class, 'updateItemStatus'])->middleware('permission:daily_work_plan.create')->name('daily-work-plans.items.status');
    });

    // Manpower Monitoring
    Route::get('/manpower', [ManpowerController::class, 'index'])->middleware('permission:manpower.view')->name('manpower.index');

    // HIRA
    Route::middleware('permission:hira.view')->group(function () {
        Route::get('/hiras', [HiraController::class, 'index'])->name('hiras.index');
        Route::get('/hiras/create', [HiraController::class, 'create'])->middleware('permission:hira.create')->name('hiras.create');
        Route::post('/hiras', [HiraController::class, 'store'])->middleware('permission:hira.create')->name('hiras.store');
        Route::get('/hiras/{hira}', [HiraController::class, 'show'])->name('hiras.show');
        Route::post('/hiras/{hira}/submit', [HiraController::class, 'submit'])->middleware('permission:hira.create')->name('hiras.submit');
        Route::post('/hiras/{hira}/review', [HiraController::class, 'review'])->middleware('permission:hira.review')->name('hiras.review');
    });

    // JSA
    Route::middleware('permission:jsa.view')->group(function () {
        Route::get('/jsas', [JsaController::class, 'index'])->name('jsas.index');
        Route::get('/jsas/create', [JsaController::class, 'create'])->middleware('permission:jsa.create')->name('jsas.create');
        Route::post('/jsas', [JsaController::class, 'store'])->middleware('permission:jsa.create')->name('jsas.store');
        Route::get('/jsas/{jsa}', [JsaController::class, 'show'])->name('jsas.show');
        Route::post('/jsas/{jsa}/submit', [JsaController::class, 'submit'])->middleware('permission:jsa.create')->name('jsas.submit');
        Route::post('/jsas/{jsa}/review', [JsaController::class, 'review'])->middleware('permission:jsa.review')->name('jsas.review');
    });

    // Permit / Izin Kerja
    Route::middleware('permission:permit.view')->group(function () {
        Route::get('/permits', [PermitController::class, 'index'])->name('permits.index');
        Route::get('/permits/create', [PermitController::class, 'create'])->middleware('permission:permit.create')->name('permits.create');
        Route::post('/permits', [PermitController::class, 'store'])->middleware('permission:permit.create')->name('permits.store');
        Route::get('/permits/{permit}', [PermitController::class, 'show'])->name('permits.show');
        Route::post('/permits/{permit}/submit', [PermitController::class, 'submit'])->middleware('permission:permit.create')->name('permits.submit');
        Route::post('/permits/{permit}/review-hsse', [PermitController::class, 'reviewHsse'])->middleware('permission:permit.review_hsse')->name('permits.review-hsse');
        Route::post('/permits/{permit}/approve-spv', [PermitController::class, 'approveSpv'])->middleware('permission:permit.approve_spv')->name('permits.approve-spv');
        Route::post('/permits/{permit}/gas-readings', [PermitController::class, 'storeGasReading'])->middleware('permission:permit.gas_reading')->name('permits.gas-readings.store');
        Route::post('/permits/{permit}/extensions', [PermitController::class, 'requestExtension'])->middleware('permission:permit.create')->name('permits.extensions.store');
        Route::post('/permits/{permit}/extensions/{extension}/decide', [PermitController::class, 'decideExtension'])->middleware('permission:permit.review_hsse')->name('permits.extensions.decide');
        Route::post('/permits/{permit}/close', [PermitController::class, 'close'])->middleware('permission:permit.close')->name('permits.close');
        Route::get('/permits/{permit}/pdf', [PermitController::class, 'downloadPdf'])->name('permits.pdf');
    });

    // Inspections
    Route::middleware('permission:inspection.view')->group(function () {
        Route::get('/inspections', [InspectionController::class, 'index'])->name('inspections.index');
        Route::get('/inspections/create', [InspectionController::class, 'create'])->middleware('permission:inspection.create')->name('inspections.create');
        Route::post('/inspections', [InspectionController::class, 'store'])->middleware('permission:inspection.create')->name('inspections.store');
        Route::get('/inspections/{inspection}', [InspectionController::class, 'show'])->name('inspections.show');
    });

    // Findings & Corrective Actions
    Route::middleware('permission:finding.view')->group(function () {
        Route::get('/findings', [FindingController::class, 'index'])->name('findings.index');
        Route::get('/findings/{finding}', [FindingController::class, 'show'])->name('findings.show');
        Route::post('/corrective-actions/{correctiveAction}/progress', [FindingController::class, 'updateProgress'])->middleware('permission:finding.update_progress')->name('corrective-actions.progress');
        Route::post('/corrective-actions/{correctiveAction}/verify', [FindingController::class, 'verify'])->middleware('permission:finding.verify')->name('corrective-actions.verify');
    });

    // Safety Observations (Internal Review Queue)
    Route::middleware('permission:observation.view')->group(function () {
        Route::get('/observations', [SafetyObservationController::class, 'index'])->name('observations.index');
        Route::get('/observations/{observation}', [SafetyObservationController::class, 'show'])->name('observations.show');
        Route::post('/observations/{observation}/review', [SafetyObservationController::class, 'review'])->middleware('permission:observation.review')->name('observations.review');
    });

    // Safety Activities
    Route::middleware('permission:activity.view')->group(function () {
        Route::get('/safety-activities', [SafetyActivityController::class, 'index'])->name('safety-activities.index');
        Route::get('/safety-activities/create', [SafetyActivityController::class, 'create'])->middleware('permission:activity.create')->name('safety-activities.create');
        Route::post('/safety-activities', [SafetyActivityController::class, 'store'])->middleware('permission:activity.create')->name('safety-activities.store');
        Route::get('/safety-activities/{safetyActivity}', [SafetyActivityController::class, 'show'])->name('safety-activities.show');
        Route::post('/safety-activities/{safetyActivity}/attendance', [SafetyActivityController::class, 'saveAttendance'])->middleware('permission:activity.create')->name('safety-activities.attendance');
        Route::post('/safety-activities/{safetyActivity}/documents', [SafetyActivityController::class, 'storeDocument'])->middleware('permission:activity.create')->name('safety-activities.documents');
        Route::post('/safety-activities/{safetyActivity}/evaluations', [SafetyActivityController::class, 'storeEvaluation'])->middleware('permission:activity.create')->name('safety-activities.evaluations');
    });

    // PPE Management
    Route::middleware('permission:ppe.view')->group(function () {
        Route::get('/ppe', [PpeController::class, 'index'])->name('ppe.index');
        Route::post('/ppe/items', [PpeController::class, 'storeItem'])->middleware('permission:ppe.manage')->name('ppe.items.store');
        Route::post('/ppe/items/{ppeItem}/stock-in', [PpeController::class, 'stockIn'])->middleware('permission:ppe.manage')->name('ppe.items.stock-in');
        Route::post('/ppe/items/{ppeItem}/inspect', [PpeController::class, 'storeInspection'])->middleware('permission:ppe.manage')->name('ppe.items.inspect');
        Route::post('/ppe/requests', [PpeController::class, 'storeRequest'])->middleware('permission:ppe.request')->name('ppe.requests.store');
        Route::post('/ppe/requests/{ppeRequest}/process', [PpeController::class, 'processRequest'])->middleware('permission:ppe.manage')->name('ppe.requests.process');
    });

    // Master Data
    Route::prefix('master')->middleware('permission:master.view')->group(function () {
        Route::get('/companies', [MasterDataController::class, 'companies'])->name('master.companies');
        Route::post('/companies', [MasterDataController::class, 'storeCompany'])->middleware('permission:master.manage')->name('master.companies.store');
        Route::put('/companies/{company}', [MasterDataController::class, 'updateCompany'])->middleware('permission:master.manage')->name('master.companies.update');

        Route::get('/areas', [MasterDataController::class, 'areas'])->name('master.areas');
        Route::post('/areas', [MasterDataController::class, 'storeArea'])->middleware('permission:master.manage')->name('master.areas.store');
        Route::post('/locations', [MasterDataController::class, 'storeLocation'])->middleware('permission:master.manage')->name('master.locations.store');

        Route::get('/work-types', [MasterDataController::class, 'workTypes'])->name('master.work-types');
        Route::post('/work-types', [MasterDataController::class, 'storeWorkType'])->middleware('permission:master.manage')->name('master.work-types.store');

        Route::get('/workers', [MasterDataController::class, 'workers'])->name('master.workers');
        Route::post('/workers', [MasterDataController::class, 'storeWorker'])->middleware('permission:master.manage')->name('master.workers.store');
        Route::post('/workers/{worker}/certifications', [MasterDataController::class, 'storeWorkerCertification'])->middleware('permission:master.manage')->name('master.workers.certifications.store');

        Route::get('/equipment', [MasterDataController::class, 'equipment'])->name('master.equipment');
        Route::post('/equipment', [MasterDataController::class, 'storeEquipment'])->middleware('permission:master.manage')->name('master.equipment.store');
    });

    // Admin Only Routes
    Route::prefix('master')->middleware('role:Administrator')->group(function () {
        Route::get('/users', [MasterDataController::class, 'users'])->name('master.users');
        Route::post('/users', [MasterDataController::class, 'storeUser'])->name('master.users.store');
        Route::put('/users/{user}/roles', [MasterDataController::class, 'updateUserRoles'])->name('master.users.roles');
        Route::get('/settings', [MasterDataController::class, 'settings'])->name('master.settings');
        Route::put('/settings', [MasterDataController::class, 'updateSettings'])->name('master.settings.update');
        Route::get('/activity-logs', [MasterDataController::class, 'activityLogs'])->name('master.activity-logs');
    });
});
