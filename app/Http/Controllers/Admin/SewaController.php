<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SewaRequest;
use App\Models\Kamar;
use App\Models\Sewa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SewaController extends Controller
{
    public function index(Request $request)
    {
        $sewas = Sewa::with(['user', 'kamar']) // eager loading, hindari N+1
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->q, fn ($q, $cari) => $q->where(function ($q) use ($cari) {
                $q->whereHas('user', fn ($u) => $u->where('name', 'like', "%{$cari}%"))
                  ->orWhereHas('kamar', fn ($k) => $k->where('nomor', 'like', "%{$cari}%"));
            }))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.sewa.index', compact('sewas'));
    }

    public function create()
    {
        $penghuni = User::where('role', 'penghuni')
            ->whereDoesntHave('sewas', fn ($q) => $q->where('status', 'aktif'))
            ->orderBy('name')
            ->get();

        $kamars = Kamar::where('status', 'kosong')->orderBy('nomor')->get();

        return view('admin.sewa.create', compact('penghuni', 'kamars'));
    }

    public function store(SewaRequest $request)
    {
        DB::transaction(function () use ($request) {
            Sewa::create($request->validated() + ['status' => 'aktif']);

            Kamar::whereKey($request->kamar_id)->update(['status' => 'terisi']);
        });

        return redirect()->route('admin.sewa.index')->with('success', 'Check-in berhasil.');
    }

    public function checkout(Sewa $sewa)
    {
        abort_if($sewa->status !== 'aktif', 404);

        DB::transaction(function () use ($sewa) {
            $sewa->update([
                'status'         => 'selesai',
                'tanggal_keluar' => now()->toDateString(),
            ]);

            $sewa->kamar()->update(['status' => 'kosong']);
        });

        return redirect()->route('admin.sewa.index')->with('success', 'Check-out berhasil.');
    }
}