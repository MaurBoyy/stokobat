<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Obat;
use App\Models\Supplier;
use App\Models\Satuan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ObatController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $categoryId = $request->query('category_id');
        $supplierId = $request->query('supplier_id');
        $satuanId = $request->query('satuan_id');
        $expiredMonth = $request->query('expired_month');

        $obats = Obat::query()
            ->with(['category', 'supplier', 'satuan', 'lokasiRak'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('nama', 'like', "%{$q}%")
                        ->orWhereHas('category', fn ($categoryQuery) => $categoryQuery->where('nama', 'like', "%{$q}%"))
                        ->orWhereHas('supplier', fn ($supplierQuery) => $supplierQuery->where('nama', 'like', "%{$q}%"))
                        ->orWhereHas('satuan', fn ($satuanQuery) => $satuanQuery->where('nama', 'like', "%{$q}%"))
                        ->orWhereHas('lokasiRak', fn ($lokasiQuery) => $lokasiQuery->where('nama', 'like', "%{$q}%"));
                });
            })
            ->when(!empty($categoryId), fn ($query) => $query->where('category_id', $categoryId))
            ->when(!empty($supplierId), fn ($query) => $query->where('supplier_id', $supplierId))
            ->when(!empty($satuanId), fn ($query) => $query->where('satuan_id', $satuanId))
            ->when(!empty($expiredMonth), fn ($query) => $query->whereYear('tanggal_kadaluarsa', substr($expiredMonth, 0, 4))->whereMonth('tanggal_kadaluarsa', substr($expiredMonth, 5, 2)))
            ->latest()
            ->paginate(8);

        $obats->appends([
            'q' => $q,
            'category_id' => $categoryId,
            'supplier_id' => $supplierId,
            'satuan_id' => $satuanId,
            'expired_month' => $expiredMonth,
        ]);

        return view('obat.index', [
            'obats' => $obats,
            'q' => $q,
            'categories' => Category::query()->orderBy('nama')->get(),
            'suppliers' => Supplier::query()->orderBy('nama')->get(),
            'satuans' => Satuan::query()->orderBy('nama')->get(),
            'filters' => [
                'category_id' => $categoryId,
                'supplier_id' => $supplierId,
                'satuan_id' => $satuanId,
                'expired_month' => $expiredMonth,
            ],
        ]);
    }

    public function create(): View
    {
        return view('obat.create', [
            'categories' => Category::query()->orderBy('nama')->get(),
            'suppliers' => Supplier::query()->orderBy('nama')->get(),
            'satuans' => Satuan::query()->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'satuan_id' => ['required', 'exists:satuans,id'],
            'nama' => ['required', 'string', 'max:255'],
            'tanggal_kadaluarsa' => ['nullable', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $validated['kode'] = $this->generateUniqueKode();
        $validated['tanggal_kadaluarsa'] = $this->normalizeExpiredMonth($validated['tanggal_kadaluarsa'] ?? null);
        $validated['stok'] = 0;

        Obat::create($validated);

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function show(Obat $obat): View
    {
        $obat->load(['category', 'supplier', 'satuan', 'lokasiRak']);
        $mutasiStoks = $obat->mutasiStoks()->with('supplier')->paginate(8);

        return view('obat.show', [
            'obat' => $obat,
            'mutasiStoks' => $mutasiStoks,
            'suppliers' => Supplier::query()->orderBy('nama')->get(),
            'satuans' => Satuan::query()->orderBy('nama')->get(),
        ]);
    }

    public function kartuStok(Request $request, Obat $obat): View
    {
        $tanggalAwal = $request->query('tanggal_awal');
        $tanggalAkhir = $request->query('tanggal_akhir');

        $query = $obat->mutasiStoks()->with('supplier');

        if (!empty($tanggalAwal)) {
            $query->whereDate('created_at', '>=', $tanggalAwal);
        }

        if (!empty($tanggalAkhir)) {
            $query->whereDate('created_at', '<=', $tanggalAkhir);
        }

        $mutasiStoks = $query->get()->sortBy('created_at')->values();

        return view('obat.kartu-stok', [
            'obat' => $obat->load(['category', 'supplier', 'satuan', 'lokasiRak']),
            'mutasiStoks' => $mutasiStoks,
            'tanggalCetak' => Carbon::now()->format('d-m-Y H:i'),
            'filters' => [
                'tanggal_awal' => $tanggalAwal,
                'tanggal_akhir' => $tanggalAkhir,
            ],
        ]);
    }

    public function edit(Obat $obat): View
    {
        return view('obat.edit', [
            'obat' => $obat,
            'categories' => Category::query()->orderBy('nama')->get(),
            'suppliers' => Supplier::query()->orderBy('nama')->get(),
            'satuans' => Satuan::query()->orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, Obat $obat): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'satuan_id' => ['required', 'exists:satuans,id'],
            'nama' => ['required', 'string', 'max:255'],
            'tanggal_kadaluarsa' => ['nullable', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $validated['tanggal_kadaluarsa'] = $this->normalizeExpiredMonth($validated['tanggal_kadaluarsa'] ?? null);

        $obat->update($validated);

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil diperbarui.');
    }

    public function destroy(Obat $obat): RedirectResponse
    {
        $obat->delete();

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil dihapus.');
    }

    private function generateUniqueKode(): string
    {
        do {
            $kode = 'OBT-' . strtoupper(Str::random(6));
        } while (Obat::query()->where('kode', $kode)->exists());

        return $kode;
    }

    private function normalizeExpiredMonth(?string $expiredMonth): ?string
    {
        if (empty($expiredMonth)) {
            return null;
        }

        return Carbon::createFromFormat('Y-m', $expiredMonth)->startOfMonth()->toDateString();
    }
}
