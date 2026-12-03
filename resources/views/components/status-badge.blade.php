@props(['status'])

@php
    // [kelas badge, kelas titik]
    $colors = [
        'kosong' => ['bg-green-50 text-green-700 ring-green-600/20', 'bg-green-500'],
        'terisi' => ['bg-sky-50 text-sky-700 ring-sky-600/20', 'bg-sky-500'],
        'perbaikan' => ['bg-amber-50 text-amber-800 ring-amber-600/20', 'bg-amber-500'],
        'aktif' => ['bg-green-50 text-green-700 ring-green-600/20', 'bg-green-500'],
        'selesai' => ['bg-stone-100 text-stone-600 ring-stone-500/20', 'bg-stone-400'],
        'belum' => ['bg-red-50 text-red-700 ring-red-600/20', 'bg-red-500'],
        'menunggu' => ['bg-amber-50 text-amber-800 ring-amber-600/20', 'bg-amber-500'],
        'lunas' => ['bg-green-50 text-green-700 ring-green-600/20', 'bg-green-500'],
        'pending' => ['bg-amber-50 text-amber-800 ring-amber-600/20', 'bg-amber-500'],
        'diterima' => ['bg-green-50 text-green-700 ring-green-600/20', 'bg-green-500'],
        'ditolak' => ['bg-red-50 text-red-700 ring-red-600/20', 'bg-red-500'],
        'baru' => ['bg-sky-50 text-sky-700 ring-sky-600/20', 'bg-sky-500'],
        'diproses' => ['bg-amber-50 text-amber-800 ring-amber-600/20', 'bg-amber-500'],
    ];
    $fallback = ['bg-stone-100 text-stone-600 ring-stone-500/20', 'bg-stone-400'];
    [$badge, $dot] = $colors[$status] ?? $fallback;
    $labels = ['menunggu' => 'Menunggu verifikasi'];
@endphp

<span {{ $attributes->class(['inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset', $badge]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $dot }}"></span>
    {{ $labels[$status] ?? ucfirst($status) }}
</span>
