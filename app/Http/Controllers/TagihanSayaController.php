<?php

namespace App\Http\Controllers;

use App\Models\Tagihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TagihanSayaController extends Controller
{
    public function index(Request $request)
    {
        $tagihans = Tagihan::with('sewa.kamar')
            ->whereHas('sewa', fn ($q) => $q->where('user_id', $request->user()->id))
            ->latest('periode')
            ->paginate(10);

        return view('tagihan.index', compact('tagihans'));
    }

    public function show(Tagihan $tagihan)
    {
        Gate::authorize('view', $tagihan);   // 403 kalau bukan miliknya

        $tagihan->load(['sewa.kamar', 'pembayarans']);

        return view('tagihan.show', compact('tagihan'));
    }
}