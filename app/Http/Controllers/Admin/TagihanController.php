<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TagihanRequest;
use App\Models\Sewa;
use App\Models\Tagihan;
use Illuminate\Http\Request;

class TagihanController extends Controller
{
    public function index(Request $request)
    {
        $tagihans = Tagihan::with(['sewa.user', 'sewa.kamar'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->q, fn ($q, $cari) => $q->whereHas('sewa.user', fn ($u) => $u->where('name', 'like', "%{$cari}%")))
            ->latest('periode')
            ->paginate(10)
            ->withQueryString();

        return view('admin.tagihan.index', compact('tagihans'));
    }

    public function create()
    {
        $sewas = Sewa::with(['user', 'kamar'])->where('status', 'aktif')->get();

        return view('admin.tagihan.create', compact('sewas'));
    }

    public function store(TagihanRequest $request)
    {
        Tagihan::create($request->validated() + ['status' => 'belum']);

        return redirect()->route('admin.tagihan.index')->with('success', 'Tagihan berhasil dibuat.');
    }

    public function show(Tagihan $tagihan)
    {
        $tagihan->load(['sewa.user', 'sewa.kamar', 'pembayarans']);

        return view('admin.tagihan.show', compact('tagihan'));
    }
}