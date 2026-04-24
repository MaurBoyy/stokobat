<?php

namespace App\Http\Controllers;

use App\Models\MutasiStok;
use App\Models\Obat;
use App\Models\StokOpname;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StokOpnameController extends Controller
{
    public function index(Request $request): View
    {
        $obatId = $request->query('obat_id');

        $stokOpnames = StokOpname::query()
            ->with(['obat.satuan'])
            ->when(!empty($obatId), fn ($query) => $query->where('obat_id', $obatId))
            ->latest()
            ->paginate(8);

        $stokOpnames->appends($request->query());

        return view('stok-opname.index', [
            'stokOpnames' => $stokOpnames,
            'obats' => Obat::query()->with('satuan')->orderBy('nama')->get(),
            'filters' => [
                'obat_id' => $obatId,
            ],
        ]);
    }

    public function storeFromIndex(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'obat_id' => ['required', 'exists:obats,id'],
            'stok_fisik' => ['required', 'integer', 'min:0'],
            'catatan' => ['nullable', 'string'],
        ]);

        $obat = Obat::query()->findOrFail($validated['obat_id']);
        $this->processStokOpname($obat, (int) $validated['stok_fisik'], $validated['catatan'] ?? null);

        return redirect()->route('stok-opname.index')->with('success', 'Stok opname berhasil disimpan.');
    }

    public function store(Request $request, Obat $obat): RedirectResponse
    {
        $validated = $request->validate([
            'stok_fisik' => ['required', 'integer', 'min:0'],
            'catatan' => ['nullable', 'string'],
        ]);

        $this->processStokOpname($obat, (int) $validated['stok_fisik'], $validated['catatan'] ?? null);

        return redirect()->route('obat.show', $obat)->with('success', 'Stok opname berhasil disimpan.');
    }

    private function processStokOpname(Obat $obat, int $stokFisik, ?string $catatan): void
    {
        DB::transaction(function () use ($obat, $stokFisik, $catatan) {
            $lockedObat = Obat::query()->lockForUpdate()->findOrFail($obat->id);

            $stokSistem = (int) $lockedObat->stok;
            $selisih = $stokFisik - $stokSistem;

            StokOpname::create([
                'obat_id' => $lockedObat->id,
                'stok_sistem' => $stokSistem,
                'stok_fisik' => $stokFisik,
                'selisih' => $selisih,
                'catatan' => $catatan,
            ]);

            if ($selisih !== 0) {
                MutasiStok::create([
                    'obat_id' => $lockedObat->id,
                    'supplier_id' => $lockedObat->supplier_id,
                    'batch_code' => null,
                    'tipe' => $selisih > 0 ? 'masuk' : 'keluar',
                    'jumlah' => abs($selisih),
                    'catatan' => 'Penyesuaian stok dari opname.' . (!empty($catatan) ? ' ' . $catatan : ''),
                ]);
            }

            $lockedObat->update(['stok' => $stokFisik]);
        });
    }
}
