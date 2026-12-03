<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use App\Models\Tagihan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        $sewa = $user->sewas()->with('kamar')->where('status', 'aktif')->first();

        $tagihanBelum = Tagihan::whereHas('sewa', fn ($q) => $q->where('user_id', $user->id))
            ->where('status', 'belum')
            ->orderBy('jatuh_tempo')
            ->get();

        $keluhanAktif = $user->keluhans()->where('status', '!=', 'selesai')->count();

        $pengumumans = Pengumuman::latest()->take(5)->get();

        return view('dashboard', compact('sewa', 'tagihanBelum', 'keluhanAktif', 'pengumumans'));
    }
}