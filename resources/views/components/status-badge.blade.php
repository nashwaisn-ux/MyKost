@props(['status'])

@php
    $colors = [
        'kosong' => 'bg-green-100 text-green-800',
        'terisi' => 'bg-blue-100 text-blue-800',
        'perbaikan' => 'bg-yellow-100 text-yellow-800',
        'aktif' => 'bg-green-100 text-green-800',
        'selesai' => 'bg-gray-100 text-gray-700',
        'belum' => 'bg-red-100 text-red-800',
        'menunggu' => 'bg-yellow-100 text-yellow-800',
        'lunas' => 'bg-green-100 text-green-800',
        'pending' => 'bg-yellow-100 text-yellow-800',
        'diterima' => 'bg-green-100 text-green-800',
        'ditolak' => 'bg-red-100 text-red-800',
        'baru' => 'bg-blue-100 text-blue-800',
        'diproses' => 'bg-yellow-100 text-yellow-800',
    ];
    $labels = ['menunggu' => 'Menunggu verifikasi'];
@endphp

<span {{ $attributes->class(['px-2 py-1 rounded text-xs', $colors[$status] ?? 'bg-gray-100 text-gray-700']) }}>
    {{ $labels[$status] ?? ucfirst($status) }}
</span>