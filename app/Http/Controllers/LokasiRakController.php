<?php

namespace App\Http\Controllers;

use App\Models\LokasiRak;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LokasiRakController extends Controller
{
    public function index(): View
    {
        $lokasiRaks = LokasiRak::query()->latest()->paginate(8);

        return view('lokasi-rak.index', compact('lokasiRaks'));
    }

    public function create(): View
    {
        return view('lokasi-rak.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255', 'unique:lokasi_raks,nama'],
            'keterangan' => ['nullable', 'string'],
        ]);

        LokasiRak::create($validated);

        return redirect()->route('lokasi-rak.index')->with('success', 'Lokasi rak berhasil ditambahkan.');
    }

    public function edit(LokasiRak $lokasi_rak): View
    {
        return view('lokasi-rak.edit', ['lokasiRak' => $lokasi_rak]);
    }

    public function update(Request $request, LokasiRak $lokasi_rak): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255', 'unique:lokasi_raks,nama,' . $lokasi_rak->id],
            'keterangan' => ['nullable', 'string'],
        ]);

        $lokasi_rak->update($validated);

        return redirect()->route('lokasi-rak.index')->with('success', 'Lokasi rak berhasil diperbarui.');
    }

    public function destroy(LokasiRak $lokasi_rak): RedirectResponse
    {
        $lokasi_rak->delete();

        return redirect()->route('lokasi-rak.index')->with('success', 'Lokasi rak berhasil dihapus.');
    }
}
