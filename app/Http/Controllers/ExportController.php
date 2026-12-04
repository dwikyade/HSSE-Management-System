<?php

namespace App\Http\Controllers;

use App\Models\Finding;
use App\Models\Inspection;
use App\Models\Permit;
use App\Models\PpeItem;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    private function streamCsv(string $filename, array $headers, callable $rowsCallback): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rowsCallback) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM for Microsoft Excel compatibility
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $headers);
            $rowsCallback($out);
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function permits(Request $request): StreamedResponse
    {
        $permits = Permit::with(['permitType', 'company', 'area', 'applicant'])->latest()->get();

        return $this->streamCsv(
            'laporan-permit-' . now()->format('Ymd') . '.csv',
            ['No. Permit', 'Jenis', 'Pekerjaan', 'Perusahaan', 'Area', 'Tgl Mulai', 'Tgl Selesai', 'Status', 'Pemohon'],
            function ($out) use ($permits) {
                foreach ($permits as $p) {
                    fputcsv($out, [
                        $p->permit_number,
                        $p->permitType->name ?? '-',
                        $p->work_title,
                        $p->company->name ?? '-',
                        $p->area->name ?? '-',
                        $p->start_date->format('Y-m-d'),
                        $p->end_date->format('Y-m-d'),
                        $p->status,
                        $p->applicant->name ?? '-',
                    ]);
                }
            }
        );
    }

    public function inspections(): StreamedResponse
    {
        $inspections = Inspection::with(['inspectionType', 'asset', 'area', 'inspector'])->latest('inspection_date')->get();

        return $this->streamCsv(
            'laporan-inspeksi-' . now()->format('Ymd') . '.csv',
            ['No. Inspeksi', 'Jenis', 'Aset', 'Area', 'Tanggal', 'Pemeriksa', 'Operator', 'No. SIO', 'Hasil'],
            function ($out) use ($inspections) {
                foreach ($inspections as $i) {
                    fputcsv($out, [
                        $i->inspection_number,
                        $i->inspectionType->name ?? '-',
                        $i->asset->name ?? '-',
                        $i->area->name ?? '-',
                        $i->inspection_date->format('Y-m-d'),
                        $i->inspector->name ?? '-',
                        $i->operator_name ?? '-',
                        $i->sio_number ?? '-',
                        $i->overall_result,
                    ]);
                }
            }
        );
    }

    public function findings(): StreamedResponse
    {
        $findings = Finding::with(['area', 'correctiveActions.pic'])->latest()->get();

        return $this->streamCsv(
            'laporan-temuan-ca-' . now()->format('Ymd') . '.csv',
            ['No. Temuan', 'Sumber', 'Judul', 'Prioritas', 'Status', 'PIC CA', 'Tenggat CA'],
            function ($out) use ($findings) {
                foreach ($findings as $f) {
                    $ca = $f->correctiveActions->first();
                    fputcsv($out, [
                        $f->finding_number,
                        $f->source_type,
                        $f->title,
                        $f->priority,
                        $f->status,
                        $ca?->pic?->name ?? '-',
                        $ca?->due_date?->format('Y-m-d') ?? '-',
                    ]);
                }
            }
        );
    }

    public function ppe(): StreamedResponse
    {
        $items = PpeItem::orderBy('name')->get();

        return $this->streamCsv(
            'laporan-stok-apd-' . now()->format('Ymd') . '.csv',
            ['Kode', 'Nama APD', 'Kategori', 'Satuan', 'Stok Saat Ini', 'Stok Minimum', 'Status Stok'],
            function ($out) use ($items) {
                foreach ($items as $it) {
                    fputcsv($out, [
                        $it->code,
                        $it->name,
                        $it->category,
                        $it->unit,
                        $it->current_stock,
                        $it->minimum_stock,
                        $it->current_stock <= $it->minimum_stock ? 'Perlu Restock' : 'Aman',
                    ]);
                }
            }
        );
    }
}
