@props(['status' => 'Draft'])

@php
    $map = [
        // Safe / Approved / Closed
        'Aktif' => ['success', 'bi-check-circle-fill'],
        'Disetujui' => ['success', 'bi-check-circle-fill'],
        'Disetujui HSSE' => ['success', 'bi-check-circle-fill'],
        'Selesai' => ['success', 'bi-check2-all'],
        'Closed' => ['success', 'bi-lock-fill'],
        'Layak' => ['success', 'bi-check-circle-fill'],
        'Aman' => ['success', 'bi-shield-check'],
        'Positif' => ['success', 'bi-hand-thumbs-up-fill'],
        'approved' => ['success', 'bi-check-circle-fill'],
        'closed' => ['success', 'bi-lock-fill'],

        // Danger / Critical / Suspended / Rejected
        'Suspend' => ['danger', 'bi-octagon-fill'],
        'Ditolak' => ['danger', 'bi-x-circle-fill'],
        'Tidak Layak' => ['danger', 'bi-exclamation-octagon-fill'],
        'Critical' => ['danger', 'bi-exclamation-octagon-fill'],
        'High' => ['danger', 'bi-exclamation-triangle-fill'],
        'Extreme' => ['danger', 'bi-exclamation-octagon-fill'],
        'Baru' => ['danger', 'bi-bell-fill'],
        'Tidak Aman' => ['danger', 'bi-exclamation-octagon-fill'],
        'suspended' => ['danger', 'bi-octagon-fill'],
        'rejected' => ['danger', 'bi-x-circle-fill'],

        // Warning / Needs Action / Pending Review
        'Diajukan' => ['warning', 'bi-hourglass-split'],
        'Dalam Review HSSE' => ['warning', 'bi-hourglass-split'],
        'Menunggu SPV' => ['warning', 'bi-person-check'],
        'Menunggu Penutupan' => ['warning', 'bi-clipboard-check'],
        'Perlu Revisi' => ['warning', 'bi-arrow-return-left'],
        'Rework' => ['warning', 'bi-arrow-repeat'],
        'Submitted for Verification' => ['warning', 'bi-patch-check'],
        'Layak dengan Catatan' => ['warning', 'bi-exclamation-triangle-fill'],
        'Medium' => ['warning', 'bi-exclamation-circle-fill'],
        'Kondisi Tidak Aman' => ['warning', 'bi-exclamation-triangle-fill'],
        'Perilaku Tidak Aman' => ['warning', 'bi-person-exclamation'],
        'Near Miss' => ['warning', 'bi-lightning-fill'],
        'Sebagian Terpenuhi' => ['warning', 'bi-pie-chart-fill'],
        'Perlu Pengadaan' => ['warning', 'bi-cart-plus'],
        'revision' => ['warning', 'bi-arrow-return-left'],

        // Info / Active Progress
        'Berlangsung' => ['info', 'bi-play-circle-fill'],
        'In Progress' => ['info', 'bi-play-circle-fill'],
        'Assigned' => ['info', 'bi-person-badge'],
        'Direncanakan' => ['info', 'bi-calendar-event'],
        'Terjadwal' => ['info', 'bi-calendar-event'],
        'Ditinjau' => ['info', 'bi-eye-fill'],
        'Ditindaklanjuti' => ['info', 'bi-tools'],
        'Open' => ['info', 'bi-folder2-open'],

        // Neutral / Draft / Archived
        'Draft' => ['neutral', 'bi-file-earmark'],
        'Ditutup' => ['neutral', 'bi-archive-fill'],
        'Tidak Valid' => ['neutral', 'bi-slash-circle'],
        'Dibatalkan' => ['neutral', 'bi-x-square'],
        'Kedaluwarsa' => ['neutral', 'bi-clock-history'],
        'Low' => ['neutral', 'bi-info-circle'],
    ];

    [$tone, $icon] = $map[$status] ?? ['neutral', 'bi-circle-fill'];
@endphp

<span {{ $attributes->merge(['class' => "hsse-badge hsse-badge-{$tone}"]) }}>
    <i class="bi {{ $icon }}" aria-hidden="true"></i>
    <span>{{ $status }}</span>
</span>
