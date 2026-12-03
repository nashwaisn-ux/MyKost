<?php

namespace App\Http\Controllers;

use App\Http\Requests\PembayaranRequest;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    public function store(PembayaranRequest $request, Tagihan $tagihan)
    {
        Gate::authorize('upload', $tagihan);

        // disk 'local' = private (storage/app/private), tidak bisa diakses langsung lewat URL
        $path = $request->file('bukti_transfer')->store('bukti-transfer', 'local');

        DB::transaction(function () use ($request, $tagihan, $path) {
            $tagihan->pembayarans()->create([
                'bukti_transfer' => $path,
                'tanggal_bayar'  => $request->tanggal_bayar,
                'status'         => 'pending',
            ]);

            $tagihan->update(['status' => 'menunggu']);
        });

        return redirect()->route('tagihan.show', $tagihan)
            ->with('success', 'Bukti pembayaran terkirim, menunggu verifikasi admin.');
    }

    // Bukti transfer itu data sensitif, jadi disajikan lewat controller + Policy
    public function bukti(Pembayaran $pembayaran)
    {
        Gate::authorize('view', $pembayaran->tagihan);

        abort_unless(Storage::disk('local')->exists($pembayaran->bukti_transfer), 404);

        return Storage::disk('local')->response($pembayaran->bukti_transfer);
    }
}