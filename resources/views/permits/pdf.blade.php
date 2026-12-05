<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Permit {{ $permit->permit_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #111; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td { border: 1px solid #333; padding: 4px 6px; text-align: left; }
        th { background: #f0f0f0; }
        .header { text-align: center; margin-bottom: 10px; border: 1px solid #333; padding: 8px; }
        .title { font-size: 14px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <table style="border: none; margin-bottom: 0;">
            <tr>
                <td style="border: none; width: 52px; vertical-align: middle;">
                    @if(file_exists(public_path('images/hsse-logo.png')))
                        <img src="{{ public_path('images/hsse-logo.png') }}" alt="Logo HSSE" style="width: 44px; height: 44px;">
                    @endif
                </td>
                <td style="border: none; text-align: center; vertical-align: middle;">
                    <div class="title">SURAT IZIN KERJA (PERMIT TO WORK)</div>
                    <div>Nomor: <strong>{{ $permit->permit_number }}</strong> | Jenis: {{ $permit->permitType->name }} | Template: {{ $permit->template->document_number ?? '-' }}</div>
                    <div>Status: <strong>{{ $permit->status }}</strong></div>
                </td>
                <td style="border: none; width: 52px;"></td>
            </tr>
        </table>
    </div>

    <table>
        <tr><th width="25%">Judul Pekerjaan</th><td colspan="3">{{ $permit->work_title }}</td></tr>
        <tr><th>Perusahaan / Vendor</th><td>{{ $permit->company->name ?? '-' }}</td><th>Area Kerja</th><td>{{ $permit->area->name ?? '-' }}</td></tr>
        <tr><th>PIC Vendor</th><td>{{ $permit->vendor_pic_name }}</td><th>Lokasi Detail</th><td>{{ $permit->exact_location ?? '-' }}</td></tr>
        <tr><th>Masa Berlaku</th><td>{{ $permit->start_date->format('d/m/Y') }} - {{ $permit->end_date->format('d/m/Y') }}</td><th>Jam Kerja</th><td>{{ $permit->start_time }} - {{ $permit->end_time }}</td></tr>
        <tr><th>Ref. JSA</th><td>{{ $permit->jsa->document_number ?? '-' }}</td><th>Ref. HIRA</th><td>{{ $permit->hira->document_number ?? '-' }}</td></tr>
        <tr><th>Deskripsi Pekerjaan</th><td colspan="3">{{ $permit->work_description }}</td></tr>
        <tr><th>APD & Fasilitas</th><td colspan="3">{{ implode(', ', $permit->ppe_facilities ?? []) ?: '-' }}</td></tr>
    </table>

    @if($permit->checklistAnswers->count())
    <table>
        <thead><tr><th width="12%">Kode</th><th>Checklist Keselamatan</th><th width="12%">Jawaban</th><th width="25%">Keterangan</th></tr></thead>
        <tbody>
            @foreach($permit->checklistAnswers as $ans)
            <tr>
                <td>{{ $ans->item->item_code ?? '-' }}</td>
                <td>{{ $ans->item->question_text ?? '-' }}</td>
                <td>{{ $ans->answer }}</td>
                <td>{{ $ans->notes }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <table>
        <thead><tr><th>Tahap</th><th>Nama</th><th>Peran</th><th>Keputusan</th><th>Waktu</th></tr></thead>
        <tbody>
            @foreach($permit->approvals as $ap)
            <tr>
                <td>{{ $ap->stage }}</td>
                <td>{{ $ap->approver->name ?? '-' }}</td>
                <td>{{ $ap->role_name }}</td>
                <td>{{ strtoupper($ap->decision) }}</td>
                <td>{{ $ap->decided_at->format('d/m/Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
