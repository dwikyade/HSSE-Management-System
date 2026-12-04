<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Company;
use App\Models\PpeDistribution;
use App\Models\PpeItem;
use App\Models\PpeRequest;
use App\Models\PpeStockTransaction;
use App\Models\User;
use App\Models\Worker;
use App\Notifications\HsseNotification;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PpeController extends Controller
{
    public function index(): View
    {
        $items = PpeItem::orderBy('name')->get();
        $requests = PpeRequest::with(['requester', 'company', 'area', 'items.item'])->latest()->take(15)->get();
        $distributions = PpeDistribution::with(['item', 'worker', 'distributor'])->latest()->take(15)->get();
        $transactions = PpeStockTransaction::with(['item', 'creator'])->latest()->take(15)->get();
        $companies = Company::where('is_active', true)->orderBy('name')->get();
        $areas = Area::where('is_active', true)->orderBy('name')->get();
        $workers = Worker::where('is_active', true)->orderBy('name')->get();

        return view('ppe.index', compact('items', 'requests', 'distributions', 'transactions', 'companies', 'areas', 'workers'));
    }

    public function storeItem(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => 'required|string|max:50|unique:ppe_items,code',
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:50',
            'unit' => 'required|string|max:30',
            'size' => 'nullable|string|max:30',
            'minimum_stock' => 'required|integer|min:0',
            'initial_stock' => 'required|integer|min:0',
        ]);

        $item = DB::transaction(function () use ($data, $request) {
            $item = PpeItem::create([
                'code' => $data['code'],
                'name' => $data['name'],
                'category' => $data['category'],
                'unit' => $data['unit'],
                'size' => $data['size'] ?? null,
                'minimum_stock' => $data['minimum_stock'],
                'current_stock' => $data['initial_stock'],
            ]);

            if ($data['initial_stock'] > 0) {
                $item->stockTransactions()->create([
                    'transaction_type' => 'in',
                    'quantity' => $data['initial_stock'],
                    'balance_after' => $data['initial_stock'],
                    'reference_type' => 'initial',
                    'notes' => 'Saldo persediaan awal',
                    'created_by' => $request->user()->id,
                ]);
            }

            return $item;
        });

        AuditLogService::log('ppe', 'create_item', "Menambahkan master APD {$item->name} (stok awal: {$item->current_stock})", $item);
        return back()->with('success', 'Master APD berhasil ditambahkan.');
    }

    public function stockIn(Request $request, PpeItem $ppeItem): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => 'required|integer|min:1',
            'batch_number' => 'nullable|string|max:100',
            'expiry_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($ppeItem, $data, $request) {
            $item = PpeItem::lockForUpdate()->findOrFail($ppeItem->id);
            $newBalance = $item->current_stock + $data['quantity'];
            $item->update(['current_stock' => $newBalance]);

            $item->stockTransactions()->create([
                'transaction_type' => 'in',
                'quantity' => $data['quantity'],
                'balance_after' => $newBalance,
                'reference_type' => 'procurement',
                'batch_number' => $data['batch_number'] ?? null,
                'expiry_date' => $data['expiry_date'] ?? null,
                'notes' => $data['notes'] ?? 'Stok masuk APD',
                'created_by' => $request->user()->id,
            ]);
        });

        AuditLogService::log('ppe', 'stock_in', "Stok masuk APD {$ppeItem->name} (+{$data['quantity']})", $ppeItem);
        return back()->with('success', 'Stok masuk APD berhasil dicatat.');
    }

    public function storeRequest(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ppe_item_id' => 'required|exists:ppe_items,id',
            'requested_qty' => 'required|integer|min:1',
            'recipient_name' => 'required|string|max:255',
            'company_id' => 'nullable|exists:companies,id',
            'area_id' => 'nullable|exists:areas,id',
            'reason' => 'required|string',
        ]);

        $ppeRequest = DB::transaction(function () use ($data, $request) {
            $num = 'PPER-' . now()->format('Ymd') . '-' . str_pad((string) (PpeRequest::count() + 1), 4, '0', STR_PAD_LEFT);
            $req = PpeRequest::create([
                'request_number' => $num,
                'requester_id' => $request->user()->id,
                'company_id' => $data['company_id'] ?? null,
                'area_id' => $data['area_id'] ?? null,
                'reason' => $data['reason'],
                'status' => 'Diajukan',
            ]);

            $req->items()->create([
                'ppe_item_id' => $data['ppe_item_id'],
                'requested_qty' => $data['requested_qty'],
                'recipient_name' => $data['recipient_name'],
            ]);

            return $req;
        });

        AuditLogService::log('ppe', 'create_request', "Mengajukan permintaan APD {$ppeRequest->request_number}", $ppeRequest);

        foreach (User::role('HSSE')->get() as $hsse) {
            $hsse->notify(new HsseNotification('Permintaan APD Baru', "Permintaan {$ppeRequest->request_number} menunggu review.", 'ppe', route('ppe.index')));
        }

        return back()->with('success', "Permintaan APD {$ppeRequest->request_number} berhasil diajukan.");
    }

    public function processRequest(Request $request, PpeRequest $ppeRequest): RedirectResponse
    {
        $data = $request->validate([
            'action' => 'required|in:approve_distribute,reject',
            'review_notes' => 'nullable|string',
        ]);

        if ($data['action'] === 'reject') {
            $ppeRequest->update([
                'status' => 'Ditolak',
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
                'review_notes' => $data['review_notes'] ?? 'Ditolak',
            ]);
            return back()->with('success', 'Permintaan APD ditolak.');
        }

        DB::transaction(function () use ($ppeRequest, $data, $request) {
            $allFulfilled = true;
            $anyDistributed = false;

            foreach ($ppeRequest->items as $reqItem) {
                $item = PpeItem::lockForUpdate()->findOrFail($reqItem->ppe_item_id);
                $need = $reqItem->requested_qty - $reqItem->distributed_qty;
                $canDistribute = min($need, max(0, $item->current_stock));
                $shortage = $need - $canDistribute;

                if ($canDistribute > 0) {
                    $anyDistributed = true;
                    $newBalance = $item->current_stock - $canDistribute;
                    $item->update(['current_stock' => $newBalance]);

                    $dist = PpeDistribution::create([
                        'distribution_number' => 'PPED-' . now()->format('Ymd') . '-' . str_pad((string) (PpeDistribution::count() + 1), 4, '0', STR_PAD_LEFT),
                        'ppe_request_id' => $ppeRequest->id,
                        'ppe_item_id' => $item->id,
                        'recipient_name' => $reqItem->recipient_name ?? $ppeRequest->requester->name,
                        'quantity' => $canDistribute,
                        'distributed_date' => now()->toDateString(),
                        'notes' => "Distribusi dari permintaan {$ppeRequest->request_number}",
                        'distributed_by' => $request->user()->id,
                    ]);

                    $item->stockTransactions()->create([
                        'transaction_type' => 'out',
                        'quantity' => $canDistribute,
                        'balance_after' => $newBalance,
                        'reference_type' => 'distribution',
                        'reference_id' => $dist->id,
                        'notes' => "Distribusi ke {$dist->recipient_name}",
                        'created_by' => $request->user()->id,
                    ]);
                }

                if ($shortage > 0) {
                    $allFulfilled = false;
                }

                $reqItem->update([
                    'approved_qty' => $reqItem->requested_qty,
                    'distributed_qty' => $reqItem->distributed_qty + $canDistribute,
                    'procurement_qty' => $shortage,
                ]);
            }

            $status = $allFulfilled ? 'Selesai' : ($anyDistributed ? 'Sebagian Terpenuhi' : 'Perlu Pengadaan');
            $ppeRequest->update([
                'status' => $status,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
                'review_notes' => $data['review_notes'] ?? null,
            ]);
        });

        AuditLogService::log('ppe', 'process_request', "Memproses permintaan APD {$ppeRequest->request_number}: {$ppeRequest->fresh()->status}", $ppeRequest);
        return back()->with('success', "Permintaan APD diproses ({$ppeRequest->fresh()->status}).");
    }

    public function storeInspection(Request $request, PpeItem $ppeItem): RedirectResponse
    {
        $data = $request->validate([
            'condition' => 'required|in:Layak,Perlu Perbaikan,Rusak,Kedaluwarsa',
            'quantity_checked' => 'required|integer|min:1',
            'quantity_damaged' => 'required|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($ppeItem, $data, $request) {
            $ppeItem->inspections()->create([
                ...$data,
                'inspection_date' => now()->toDateString(),
                'inspector_id' => $request->user()->id,
            ]);

            if ($data['quantity_damaged'] > 0 && in_array($data['condition'], ['Rusak', 'Kedaluwarsa'])) {
                $item = PpeItem::lockForUpdate()->findOrFail($ppeItem->id);
                $deduct = min($data['quantity_damaged'], $item->current_stock);
                if ($deduct > 0) {
                    $newBalance = $item->current_stock - $deduct;
                    $item->update(['current_stock' => $newBalance]);
                    $item->stockTransactions()->create([
                        'transaction_type' => $data['condition'] === 'Kedaluwarsa' ? 'expired' : 'damaged',
                        'quantity' => $deduct,
                        'balance_after' => $newBalance,
                        'reference_type' => 'inspection',
                        'notes' => "Pengurangan APD {$data['condition']}: " . ($data['notes'] ?? '-'),
                        'created_by' => $request->user()->id,
                    ]);
                }
            }
        });

        AuditLogService::log('ppe', 'inspect', "Inspeksi kondisi APD {$ppeItem->name}: {$data['condition']}", $ppeItem);
        return back()->with('success', 'Inspeksi kondisi APD berhasil dicatat.');
    }
}
