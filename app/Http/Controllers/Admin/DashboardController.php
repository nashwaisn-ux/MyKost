<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\Keluhan;
use App\Models\Tagihan;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'kamar_total'     => Kamar::count(),
            'kamar_terisi'    => Kamar::where('status', 'terisi')->count(),
            'kamar_kosong'    => Kamar::where('status', 'kosong')->count(),
            'kamar_perbaikan' => Kamar::where('status', 'perbaikan')->count(),

            'tagihan_belum_lunas' => Tagihan::where('status', '!=', 'lunas')->count(),
            'tagihan_menunggu'    => Tagihan::where('status', 'menunggu')->count(),
            'tagihan_terlambat'   => Tagihan::where('status', '!=', 'lunas')
                                        ->whereDate('jatuh_tempo', '<', today())->count(),

            'keluhan_baru' => Keluhan::where('status', 'baru')->count(),

            'pendapatan_bulan_ini' => Tagihan::where('status', 'lunas')
                                        ->whereYear('periode', now()->year)
                                        ->whereMonth('periode', now()->month)
                                        ->sum('jumlah'),
        ];

        $menunggu = Tagihan::with(['sewa.user', 'sewa.kamar'])
            ->where('status', 'menunggu')
            ->latest()
            ->take(5)
            ->get();

        $keluhanBaru = Keluhan::with(['user', 'kamar'])
            ->where('status', 'baru')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'menunggu', 'keluhanBaru'));
    }
}