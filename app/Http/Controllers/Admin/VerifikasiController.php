<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VerifikasiController extends Controller
{
    public function terima(Pembayaran $pembayaran)
    {
        abort_if($pembayaran->status !== 'pending', 404);

        DB::transaction(function () use ($pembayaran) {
            $pembayaran->update(['status' => 'diterima']);
            $pembayaran->tagihan()->update(['status' => 'lunas']);
            $pembayaran->tagihan->sewa->user->notify(new \App\Notifications\PembayaranDiverifikasi($pembayaran->fresh()));
        });

        return back()->with('success', 'Pembayaran diterima, tagihan lunas.');
    }

    public function tolak(Request $request, Pembayaran $pembayaran)
    {
        abort_if($pembayaran->status !== 'pending', 404);

        $data = $request->validate([
            'catatan' => ['required', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($pembayaran, $data) {
            $pembayaran->update(['status' => 'ditolak', 'catatan' => $data['catatan']]);
            $pembayaran->tagihan()->update(['status' => 'belum']);
            $pembayaran->tagihan->sewa->user->notify(new \App\Notifications\PembayaranDiverifikasi($pembayaran->fresh()));
        });

        return back()->with('success', 'Pembayaran ditolak.');
    }
}