<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Keluhan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KeluhanController extends Controller
{
    public function index(Request $request)
    {
        $keluhans = Keluhan::with(['user', 'kamar'])
            ->when($request->q, fn ($q, $cari) => $q->whereHas('user', fn ($u) => $u->where('name', 'like', "%{$cari}%")))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.keluhan.index', compact('keluhans'));
    }

    public function show(Keluhan $keluhan)
    {
        $keluhan->load(['user', 'kamar']);

        return view('admin.keluhan.show', compact('keluhan'));
    }

    // Dipanggil lewat Ajax, balasannya JSON
    public function updateStatus(Request $request, Keluhan $keluhan)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Keluhan::STATUS)],
        ]);

        $keluhan->update($data);

        return response()->json([
            'message' => 'Status keluhan diubah menjadi ' . ucfirst($keluhan->status) . '.',
            'status'  => $keluhan->status,
        ]);
    }

    // Form biasa: tanggapan + status
    public function tanggapi(Request $request, Keluhan $keluhan)
    {
        $data = $request->validate([
            'tanggapan' => ['required', 'string', 'max:2000'],
            'status'    => ['required', Rule::in(Keluhan::STATUS)],
        ]);

        $keluhan->update($data);

        return back()->with('success', 'Tanggapan tersimpan.');
    }
}