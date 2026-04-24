<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\PemesananSupplier;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PemesananSupplierController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'supplier_id' => $request->query('supplier_id'),
            'status' => $request->query('status'),
            'tanggal_awal' => $request->query('tanggal_awal'),
            'tanggal_akhir' => $request->query('tanggal_akhir'),
        ];

        $pemesananSuppliers = $this->buildFilteredQuery($filters)
            ->latest()
            ->paginate(10);

        $pemesananSuppliers->appends($request->query());

        return view('pemesanan-supplier.index', [
            'pemesananSuppliers' => $pemesananSuppliers,
            'suppliers' => Supplier::query()->orderBy('nama')->get(),
            'obats' => Obat::query()->with('satuan')->orderBy('nama')->get(),
            'filters' => $filters,
            'statusOptions' => $this->statusOptions(),
        ]);
    }

    public function exportPdf(Request $request): View
    {
        $filters = [
            'supplier_id' => $request->query('supplier_id'),
            'status' => $request->query('status'),
            'tanggal_awal' => $request->query('tanggal_awal'),
            'tanggal_akhir' => $request->query('tanggal_akhir'),
        ];

        return view('pemesanan-supplier.pdf', [
            'pemesananSuppliers' => $this->buildFilteredQuery($filters)->latest()->get(),
            'filters' => $filters,
            'statusOptions' => $this->statusOptions(),
            'tanggalCetak' => Carbon::now()->format('d-m-Y H:i'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'obat_id' => [
                'required',
                Rule::exists('obats', 'id')->where(function ($query) use ($request) {
                    $query->where('supplier_id', $request->input('supplier_id'));
                }),
            ],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_pesan' => ['required', 'date'],
            'catatan' => ['nullable', 'string'],
        ], [
            'obat_id.exists' => 'Obat yang dipilih tidak tersedia untuk supplier ini.',
        ]);

        $validated['status'] = PemesananSupplier::STATUS_DIAJUKAN;

        PemesananSupplier::create($validated);

        return redirect()->route('pemesanan-supplier.index')->with('success', 'Pemesanan supplier berhasil dibuat.');
    }

    public function updateStatus(Request $request, PemesananSupplier $pemesananSupplier): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:' . implode(',', array_keys($this->statusOptions()))],
        ]);

        $pemesananSupplier->update([
            'status' => $validated['status'],
        ]);

        return redirect()->route('pemesanan-supplier.index')->with('success', 'Status pemesanan berhasil diperbarui.');
    }

    public function destroy(PemesananSupplier $pemesananSupplier): RedirectResponse
    {
        $pemesananSupplier->delete();

        return redirect()->route('pemesanan-supplier.index')->with('success', 'Pemesanan supplier berhasil dihapus.');
    }

    /**
     * @return array<string, string>
     */
    private function statusOptions(): array
    {
        return [
            PemesananSupplier::STATUS_DIAJUKAN => 'Diajukan',
            PemesananSupplier::STATUS_DIPROSES => 'Diproses',
            PemesananSupplier::STATUS_DITERIMA => 'Diterima',
            PemesananSupplier::STATUS_DIBATALKAN => 'Dibatalkan',
        ];
    }

    /**
     * @param array<string, mixed> $filters
     */
    private function buildFilteredQuery(array $filters): Builder
    {
        return PemesananSupplier::query()
            ->with(['supplier', 'obat.satuan'])
            ->when(!empty($filters['supplier_id']), fn ($query) => $query->where('supplier_id', $filters['supplier_id']))
            ->when(!empty($filters['status']), fn ($query) => $query->where('status', $filters['status']))
            ->when(!empty($filters['tanggal_awal']), fn ($query) => $query->whereDate('tanggal_pesan', '>=', $filters['tanggal_awal']))
            ->when(!empty($filters['tanggal_akhir']), fn ($query) => $query->whereDate('tanggal_pesan', '<=', $filters['tanggal_akhir']));
    }
}
