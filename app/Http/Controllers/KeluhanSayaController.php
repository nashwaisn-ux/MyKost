<?php

namespace App\Http\Controllers;

use App\Http\Requests\KeluhanRequest;
use App\Models\Keluhan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class KeluhanSayaController extends Controller
{
    public function index(Request $request)
    {
        $keluhans = $request->user()->keluhans()
            ->with('kamar')
            ->latest()
            ->paginate(10);

        return view('keluhan.index', compact('keluhans'));
    }

    public function create(Request $request)
    {
        if (! $request->user()->sewas()->where('status', 'aktif')->exists()) {
            return redirect()->route('keluhan.index')
                ->with('error', 'Kamu belum punya sewa aktif, jadi belum bisa mengirim keluhan.');
        }

        return view('keluhan.create');
    }

    public function store(KeluhanRequest $request)
    {
        $sewa = $request->user()->sewas()->where('status', 'aktif')->first();

        if (! $sewa) {
            return redirect()->route('keluhan.index')
                ->with('error', 'Kamu belum punya sewa aktif.');
        }

        $data = $request->validated();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('keluhan', 'public');
        }

        Keluhan::create($data + [
            'user_id'  => $request->user()->id,
            'kamar_id' => $sewa->kamar_id,   // kamar diambil dari sewa aktif, bukan dari input
            'status'   => 'baru',
        ]);

        return redirect()->route('keluhan.index')->with('success', 'Keluhan terkirim.');
    }

    public function show(Keluhan $keluhan)
    {
        Gate::authorize('view', $keluhan);   // 403 kalau bukan miliknya

        $keluhan->load('kamar');

        return view('keluhan.show', compact('keluhan'));
    }
}