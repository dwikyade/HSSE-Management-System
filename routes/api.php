<?php

use App\Models\Area;
use App\Models\Finding;
use App\Models\Inspection;
use App\Models\Permit;
use App\Models\PpeItem;
use App\Models\SafetyObservation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

// Public API Health & Observation Tracking
Route::get('/health', fn () => response()->json([
    'status' => 'ok',
    'app' => config('app.name'),
    'timezone' => config('app.timezone'),
    'timestamp' => now()->toIso8601String(),
]));

Route::get('/observations/track/{code}', function (string $code) {
    $obs = SafetyObservation::where('tracking_code', $code)->firstOrFail();
    return response()->json([
        'tracking_code' => $obs->tracking_code,
        'category' => $obs->category,
        'location_text' => $obs->location_text,
        'status' => $obs->status,
        'review_notes' => $obs->review_notes,
        'created_at' => $obs->created_at,
    ]);
});

// Sanctum Token Login
Route::post('/login', function (Request $request) {
    $data = $request->validate([
        'email' => 'required|email',
        'password' => 'required|string',
    ]);

    $user = User::where('email', $data['email'])->first();
    if (! $user || ! Hash::check($data['password'], $user->password) || ! $user->is_active) {
        return response()->json(['message' => 'Kredensial tidak valid atau akun nonaktif.'], 401);
    }

    $token = $user->createToken('hsse-api')->plainTextToken;
    return response()->json([
        'token' => $token,
        'user' => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'roles' => $user->getRoleNames(),
        ],
    ]);
});

// Protected API Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn (Request $request) => response()->json([
        'user' => $request->user(),
        'roles' => $request->user()->getRoleNames(),
        'permissions' => $request->user()->getAllPermissions()->pluck('name'),
    ]));

    Route::get('/dashboard/summary', fn () => response()->json([
        'active_permits' => Permit::where('status', 'Aktif')->count(),
        'pending_permits' => Permit::whereIn('status', ['Diajukan', 'Dalam Review HSSE', 'Menunggu SPV'])->count(),
        'open_findings' => Finding::where('status', '!=', 'Closed')->count(),
        'new_observations' => SafetyObservation::where('status', 'Baru')->count(),
        'low_stock_ppe' => PpeItem::whereColumn('current_stock', '<=', 'minimum_stock')->where('is_active', true)->count(),
    ]));

    Route::get('/areas/{area}/locations', fn (Area $area) => response()->json(
        $area->locations()->where('is_active', true)->orderBy('name')->get(['id', 'code', 'name'])
    ));

    Route::get('/permits', function (Request $request) {
        abort_unless($request->user()->can('permit.view'), 403);
        return Permit::with(['permitType:id,name', 'area:id,name', 'company:id,name'])
            ->latest()
            ->paginate(15);
    });

    Route::get('/inspections', function (Request $request) {
        abort_unless($request->user()->can('inspection.view'), 403);
        return Inspection::with(['inspectionType:id,name', 'asset:id,name', 'area:id,name'])
            ->latest('inspection_date')
            ->paginate(15);
    });

    Route::get('/findings', function (Request $request) {
        abort_unless($request->user()->can('finding.view'), 403);
        return Finding::with(['area:id,name', 'correctiveActions:id,finding_id,action_number,status,due_date'])
            ->latest()
            ->paginate(15);
    });

    Route::get('/ppe/items', function (Request $request) {
        abort_unless($request->user()->can('ppe.view'), 403);
        return PpeItem::where('is_active', true)->orderBy('name')->get();
    });
});
