<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MutasiStok;
use App\Models\Obat;
use App\Models\Satuan;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MutasiStokController extends Controller
{
    public function obatMasuk(Request $request): View
    {
        $obats = Obat::query()->with(['category', 'satuan'])->orderBy('nama')->get();
        $categories = Category::query()->orderBy('nama')->get();
        $satuans = Satuan::query()->orderBy('nama')->get();

        $filters = [
            'obat_id' => $request->query('obat_id'),
            'category_id' => $request->query('category_id'),
            'satuan_id' => $request->query('satuan_id'),
            'tanggal_awal' => $request->query('tanggal_awal'),
            'tanggal_akhir' => $request->query('tanggal_akhir'),
        ];

        $mutasiStoks = MutasiStok::query()
            ->with(['obat.category', 'obat.satuan'])
            ->where('tipe', 'masuk')
            ->when(!empty($filters['obat_id']), fn ($query) => $query->where('obat_id', $filters['obat_id']))
            ->when(!empty($filters['category_id']), function ($query) use ($filters) {
                $query->whereHas('obat', fn ($obatQuery) => $obatQuery->where('category_id', $filters['category_id']));
            })
            ->when(!empty($filters['satuan_id']), function ($query) use ($filters) {
                $query->whereHas('obat', fn ($obatQuery) => $obatQuery->where('satuan_id', $filters['satuan_id']));
            })
            ->when(!empty($filters['tanggal_awal']), fn ($query) => $query->whereDate('created_at', '>=', $filters['tanggal_awal']))
            ->when(!empty($filters['tanggal_akhir']), fn ($query) => $query->whereDate('created_at', '<=', $filters['tanggal_akhir']))
            ->latest()
            ->paginate(10);

        $mutasiStoks->appends($request->query());

        return view('transaksi.obat-masuk', [
            'obats' => $obats,
            'categories' => $categories,
            'satuans' => $satuans,
            'mutasiStoks' => $mutasiStoks,
            'filters' => $filters,
        ]);
    }

    public function obatKeluar(Request $request): View
    {
        $obats = Obat::query()->with(['category', 'satuan'])->orderBy('nama')->get();
        $categories = Category::query()->orderBy('nama')->get();
        $satuans = Satuan::query()->orderBy('nama')->get();

        $filters = [
            'obat_id' => $request->query('obat_id'),
            'category_id' => $request->query('category_id'),
            'satuan_id' => $request->query('satuan_id'),
            'tanggal_awal' => $request->query('tanggal_awal'),
            'tanggal_akhir' => $request->query('tanggal_akhir'),
        ];

        $mutasiStoks = MutasiStok::query()
            ->with(['obat.category', 'obat.satuan'])
            ->where('tipe', 'keluar')
            ->when(!empty($filters['obat_id']), fn ($query) => $query->where('obat_id', $filters['obat_id']))
            ->when(!empty($filters['category_id']), function ($query) use ($filters) {
                $query->whereHas('obat', fn ($obatQuery) => $obatQuery->where('category_id', $filters['category_id']));
            })
            ->when(!empty($filters['satuan_id']), function ($query) use ($filters) {
                $query->whereHas('obat', fn ($obatQuery) => $obatQuery->where('satuan_id', $filters['satuan_id']));
            })
            ->when(!empty($filters['tanggal_awal']), fn ($query) => $query->whereDate('created_at', '>=', $filters['tanggal_awal']))
            ->when(!empty($filters['tanggal_akhir']), fn ($query) => $query->whereDate('created_at', '<=', $filters['tanggal_akhir']))
            ->latest()
            ->paginate(10);

        $mutasiStoks->appends($request->query());

        return view('transaksi.obat-keluar', [
            'obats' => $obats,
            'categories' => $categories,
            'satuans' => $satuans,
            'mutasiStoks' => $mutasiStoks,
            'filters' => $filters,
        ]);
    }

    public function storeObatMasuk(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'obat_id' => ['required', 'exists:obats,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_masuk' => ['required', 'date'],
            'tanggal_kadaluarsa_bulan' => ['required', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
            'catatan' => ['nullable', 'string'],
        ]);

        $obat = Obat::query()->findOrFail($validated['obat_id']);
        $tanggalMasuk = Carbon::parse($validated['tanggal_masuk'])->setTimeFrom(now());
        $tanggalKadaluarsa = Carbon::createFromFormat('Y-m', $validated['tanggal_kadaluarsa_bulan'])->startOfMonth();

        $obat->update([
            'tanggal_kadaluarsa' => $tanggalKadaluarsa->toDateString(),
        ]);

        $this->createMutationAndAdjustStock(
            $obat,
            'masuk',
            (int) $validated['jumlah'],
            null,
            $validated['catatan'] ?? null,
            $tanggalMasuk
        );

        return redirect()->route('transaksi.obat-masuk')->with('success', 'Obat masuk berhasil dicatat.');
    }

    public function storeObatKeluar(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'obat_id' => ['required', 'exists:obats,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_keluar' => ['required', 'date'],
            'catatan' => ['nullable', 'string'],
        ]);

        $obat = Obat::query()->findOrFail($validated['obat_id']);
        $tanggalKeluar = Carbon::parse($validated['tanggal_keluar'])->setTimeFrom(now());

        $this->createMutationAndAdjustStock(
            $obat,
            'keluar',
            (int) $validated['jumlah'],
            null,
            $validated['catatan'] ?? null,
            $tanggalKeluar
        );

        return redirect()->route('transaksi.obat-keluar')->with('success', 'Obat keluar berhasil dicatat.');
    }

    public function returObat(Request $request): View
    {
        $obats = Obat::query()->with(['category', 'satuan'])->orderBy('nama')->get();
        $categories = Category::query()->orderBy('nama')->get();
        $satuans = Satuan::query()->orderBy('nama')->get();

        $filters = [
            'obat_id' => $request->query('obat_id'),
            'category_id' => $request->query('category_id'),
            'satuan_id' => $request->query('satuan_id'),
            'tanggal_awal' => $request->query('tanggal_awal'),
            'tanggal_akhir' => $request->query('tanggal_akhir'),
        ];

        $mutasiStoks = MutasiStok::query()
            ->with(['obat.category', 'obat.satuan'])
            ->where('tipe', 'keluar')
            ->where(function ($query) {
                $query->where('catatan', 'like', 'Retur:%')
                    ->orWhere('catatan', 'like', 'retur:%')
                    ->orWhere('catatan', 'like', 'Retur Obat%')
                    ->orWhere('catatan', 'like', 'retur obat%');
            })
            ->when(!empty($filters['obat_id']), fn ($query) => $query->where('obat_id', $filters['obat_id']))
            ->when(!empty($filters['category_id']), function ($query) use ($filters) {
                $query->whereHas('obat', fn ($obatQuery) => $obatQuery->where('category_id', $filters['category_id']));
            })
            ->when(!empty($filters['satuan_id']), function ($query) use ($filters) {
                $query->whereHas('obat', fn ($obatQuery) => $obatQuery->where('satuan_id', $filters['satuan_id']));
            })
            ->when(!empty($filters['tanggal_awal']), fn ($query) => $query->whereDate('created_at', '>=', $filters['tanggal_awal']))
            ->when(!empty($filters['tanggal_akhir']), fn ($query) => $query->whereDate('created_at', '<=', $filters['tanggal_akhir']))
            ->latest()
            ->paginate(10);

        $mutasiStoks->appends($request->query());

        return view('transaksi.retur-obat', [
            'obats' => $obats,
            'categories' => $categories,
            'satuans' => $satuans,
            'mutasiStoks' => $mutasiStoks,
            'filters' => $filters,
        ]);
    }

    public function storeReturObat(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'obat_id' => ['required', 'exists:obats,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_retur' => ['required', 'date'],
            'catatan' => ['nullable', 'string'],
        ]);

        $obat = Obat::query()->findOrFail($validated['obat_id']);
        $tanggalRetur = Carbon::parse($validated['tanggal_retur'])->setTimeFrom(now());
        $catatanRetur = 'Retur: ' . trim((string) ($validated['catatan'] ?? 'Retur obat ke supplier'));

        $this->createMutationAndAdjustStock(
            $obat,
            'keluar',
            (int) $validated['jumlah'],
            null,
            $catatanRetur,
            $tanggalRetur
        );

        return redirect()->route('transaksi.retur-obat')->with('success', 'Retur obat berhasil dicatat.');
    }

    private function buildFilteredQuery(Request $request)
    {
        $tanggalAwal = $request->query('tanggal_awal');
        $tanggalAkhir = $request->query('tanggal_akhir');
        $tipe = $request->query('tipe');
        $obatId = $request->query('obat_id');

        $query = MutasiStok::query()->with(['obat', 'supplier'])->latest();

        if (!empty($tanggalAwal)) {
            $query->whereDate('created_at', '>=', $tanggalAwal);
        }

        if (!empty($tanggalAkhir)) {
            $query->whereDate('created_at', '<=', $tanggalAkhir);
        }

        if (in_array($tipe, ['masuk', 'keluar'], true)) {
            $query->where('tipe', $tipe);
        }

        if (!empty($obatId)) {
            $query->where('obat_id', $obatId);
        }

        return $query;
    }

    public function report(Request $request): View
    {
        $tanggalAwal = $request->query('tanggal_awal');
        $tanggalAkhir = $request->query('tanggal_akhir');
        $tipe = $request->query('tipe');
        $obatId = $request->query('obat_id');

        $mutasiStoks = $this->buildFilteredQuery($request)->paginate(8);
        $mutasiStoks->appends($request->query());

        $summaryQuery = MutasiStok::query();
        if (!empty($tanggalAwal)) {
            $summaryQuery->whereDate('created_at', '>=', $tanggalAwal);
        }
        if (!empty($tanggalAkhir)) {
            $summaryQuery->whereDate('created_at', '<=', $tanggalAkhir);
        }
        if (!empty($obatId)) {
            $summaryQuery->where('obat_id', $obatId);
        }

        $totalMasuk = (int) (clone $summaryQuery)->where('tipe', 'masuk')->sum('jumlah');
        $totalKeluar = (int) (clone $summaryQuery)->where('tipe', 'keluar')->sum('jumlah');

        return view('laporan.mutasi', [
            'mutasiStoks' => $mutasiStoks,
            'obats' => Obat::query()->orderBy('nama')->get(),
            'suppliers' => Supplier::query()->orderBy('nama')->get(),
            'filters' => [
                'tanggal_awal' => $tanggalAwal,
                'tanggal_akhir' => $tanggalAkhir,
                'tipe' => $tipe,
                'obat_id' => $obatId,
            ],
            'totalMasuk' => $totalMasuk,
            'totalKeluar' => $totalKeluar,
        ]);
    }

    public function exportExcel(Request $request): StreamedResponse
    {
        $filename = 'laporan-mutasi-' . Carbon::now()->format('Ymd-His') . '.csv';
        $rows = $this->buildFilteredQuery($request)->get();

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');

            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, ['Tanggal', 'Obat', 'Tipe', 'Jumlah', 'Supplier', 'Batch Code', 'Catatan']);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->created_at->format('d-m-Y H:i'),
                    $row->obat?->nama ?? '-',
                    strtoupper($row->tipe),
                    $row->jumlah,
                    $row->supplier?->nama ?? '-',
                    $row->batch_code ?? '-',
                    $row->catatan ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportPdf(Request $request): View
    {
        return view('laporan.mutasi-pdf', [
            'mutasiStoks' => $this->buildFilteredQuery($request)->get()->sortBy('created_at')->values(),
            'filters' => [
                'tanggal_awal' => $request->query('tanggal_awal'),
                'tanggal_akhir' => $request->query('tanggal_akhir'),
                'tipe' => $request->query('tipe'),
                'obat_id' => $request->query('obat_id'),
            ],
            'tanggalCetak' => Carbon::now()->format('d-m-Y H:i'),
        ]);
    }

    public function store(Request $request, Obat $obat): RedirectResponse
    {
        $validated = $request->validate([
            'tipe' => ['required', 'in:masuk,keluar'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'batch_code' => ['nullable', 'string', 'max:255'],
            'catatan' => ['nullable', 'string'],
        ]);

        if ($validated['tipe'] === 'masuk' && empty($validated['batch_code'])) {
            throw ValidationException::withMessages([
                'batch_code' => 'Batch code wajib diisi untuk stok masuk.',
            ]);
        }

        $this->createMutationAndAdjustStock(
            $obat,
            $validated['tipe'],
            (int) $validated['jumlah'],
            $validated['batch_code'] ?? null,
            $validated['catatan'] ?? null
        );

        return redirect()->route('obat.show', $obat)->with('success', 'Mutasi stok berhasil dicatat.');
    }

    private function createMutationAndAdjustStock(Obat $obat, string $tipe, int $jumlah, ?string $batchCode, ?string $catatan, ?Carbon $tanggalTransaksi = null): void
    {
        DB::transaction(function () use ($obat, $tipe, $jumlah, $batchCode, $catatan, $tanggalTransaksi) {
            $lockedObat = Obat::query()->lockForUpdate()->findOrFail($obat->id);

            if ($tipe === 'keluar' && $jumlah > $lockedObat->stok) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Stok tidak mencukupi untuk transaksi keluar.',
                ]);
            }

            $payload = [
                'obat_id' => $lockedObat->id,
                'supplier_id' => $lockedObat->supplier_id,
                'batch_code' => $batchCode,
                'tipe' => $tipe,
                'jumlah' => $jumlah,
                'catatan' => $catatan,
            ];

            if ($tanggalTransaksi !== null) {
                $payload['created_at'] = $tanggalTransaksi;
                $payload['updated_at'] = $tanggalTransaksi;
            }

            MutasiStok::create($payload);

            $stokBaru = $tipe === 'masuk'
                ? $lockedObat->stok + $jumlah
                : $lockedObat->stok - $jumlah;

            $lockedObat->update(['stok' => $stokBaru]);
        });
    }
}
