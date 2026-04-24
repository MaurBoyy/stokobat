@extends('layouts.app')

@section('content')
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
        <div>
            <h1 class="text-2xl font-black tracking-tight text-slate-900">Pemesanan Supplier</h1>
            <p class="mt-1 text-sm text-slate-500">Catat pemesanan obat ke supplier dan pantau statusnya.</p>
        </div>

        <form method="POST" action="{{ route('pemesanan-supplier.store') }}" class="mt-4 grid gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 md:grid-cols-2 lg:grid-cols-5">
            @csrf
            <div>
                <label for="supplier_id" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-600">Supplier</label>
                <select id="supplier_id" name="supplier_id" class="w-full rounded border border-slate-300 px-3 py-2 text-sm" required>
                    <option value="">Pilih supplier</option>
                    @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" @selected((string) old('supplier_id') === (string) $supplier->id)>{{ $supplier->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="lg:col-span-2">
                <label for="obat_id" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-600">Obat</label>
                <select id="obat_id" name="obat_id" class="w-full rounded border border-slate-300 px-3 py-2 text-sm" required>
                    <option value="">Pilih obat</option>
                    @foreach ($obats as $obat)
                        <option value="{{ $obat->id }}" data-supplier-id="{{ $obat->supplier_id ?? '' }}" @selected((string) old('obat_id') === (string) $obat->id)>
                            {{ $obat->nama }}{{ $obat->satuan?->nama ? ' (' . $obat->satuan->nama . ')' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="jumlah" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-600">Jumlah</label>
                <input id="jumlah" name="jumlah" type="number" min="1" value="{{ old('jumlah') }}" class="w-full rounded border border-slate-300 px-3 py-2 text-sm" required>
            </div>
            <div>
                <label for="tanggal_pesan" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-600">Tanggal Pesan</label>
                <input id="tanggal_pesan" name="tanggal_pesan" type="date" value="{{ old('tanggal_pesan', now()->format('Y-m-d')) }}" class="w-full rounded border border-slate-300 px-3 py-2 text-sm" required>
            </div>
            <div class="md:col-span-2 lg:col-span-4">
                <label for="catatan" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-600">Catatan</label>
                <input id="catatan" name="catatan" type="text" value="{{ old('catatan') }}" class="w-full rounded border border-slate-300 px-3 py-2 text-sm" placeholder="Catatan pemesanan (opsional)">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="w-full rounded bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Buat Pesanan</button>
            </div>
        </form>

        <form method="GET" action="{{ route('pemesanan-supplier.index') }}" class="mt-4 grid gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 md:grid-cols-2 lg:grid-cols-4">
            <div>
                <label for="filter_supplier_id" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-600">Filter Supplier</label>
                <select id="filter_supplier_id" name="supplier_id" class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Semua supplier</option>
                    @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" @selected((string) ($filters['supplier_id'] ?? '') === (string) $supplier->id)>{{ $supplier->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="filter_status" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-600">Filter Status</label>
                <select id="filter_status" name="status" class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Semua status</option>
                    @foreach ($statusOptions as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="filter_tanggal_awal" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-600">Tanggal Awal</label>
                <input id="filter_tanggal_awal" type="date" name="tanggal_awal" value="{{ $filters['tanggal_awal'] ?? '' }}" class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label for="filter_tanggal_akhir" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-600">Tanggal Akhir</label>
                <input id="filter_tanggal_akhir" type="date" name="tanggal_akhir" value="{{ $filters['tanggal_akhir'] ?? '' }}" class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="md:col-span-2 lg:col-span-4 flex items-center gap-2">
                <button type="submit" class="rounded bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Filter</button>
                <a href="{{ route('pemesanan-supplier.index') }}" class="rounded bg-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-300">Reset</a>
                <a href="{{ route('pemesanan-supplier.export.pdf', request()->query()) }}" target="_blank" class="rounded bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Export PDF</a>
            </div>
        </form>

        <div class="mt-5 overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-left text-slate-600">
                        <th class="px-3 py-2">Tanggal Pesan</th>
                        <th class="px-3 py-2">Supplier</th>
                        <th class="px-3 py-2">Obat</th>
                        <th class="px-3 py-2">Jumlah</th>
                        <th class="px-3 py-2">Status</th>
                        <th class="px-3 py-2">Catatan</th>
                        <th class="px-3 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pemesananSuppliers as $item)
                        <tr class="border-b border-slate-100">
                            <td class="px-3 py-2">{{ $item->tanggal_pesan?->format('d-m-Y') ?? '-' }}</td>
                            <td class="px-3 py-2">{{ $item->supplier?->nama ?? '-' }}</td>
                            <td class="px-3 py-2">{{ $item->obat?->nama ?? '-' }}</td>
                            <td class="px-3 py-2">{{ $item->jumlah }} {{ $item->obat?->satuan?->nama ?? '' }}</td>
                            <td class="px-3 py-2">
                                @php
                                    $statusClass = match ($item->status) {
                                        'diterima' => 'bg-emerald-100 text-emerald-700',
                                        'diproses' => 'bg-amber-100 text-amber-800',
                                        'dibatalkan' => 'bg-rose-100 text-rose-700',
                                        default => 'bg-slate-100 text-slate-700',
                                    };
                                @endphp
                                <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $statusClass }}">{{ $statusOptions[$item->status] ?? ucfirst($item->status) }}</span>
                            </td>
                            <td class="px-3 py-2">{{ $item->catatan ?: '-' }}</td>
                            <td class="px-3 py-2">
                                <div class="flex items-center gap-2">
                                    <form method="POST" action="{{ route('pemesanan-supplier.status.update', $item) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="rounded border border-slate-300 px-2 py-1 text-xs">
                                            @foreach ($statusOptions as $value => $label)
                                                <option value="{{ $value }}" @selected($item->status === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="rounded bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-200">Update</button>
                                    </form>
                                    <form method="POST" action="{{ route('pemesanan-supplier.destroy', $item) }}" onsubmit="return confirm('Hapus pemesanan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded bg-rose-100 px-2 py-1 text-xs font-semibold text-rose-700 hover:bg-rose-200">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-3 py-8 text-center text-slate-500">Belum ada data pemesanan supplier.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $pemesananSuppliers->links() }}</div>
    </div>

    <script>
        (function () {
            const supplierSelect = document.getElementById('supplier_id');
            const obatSelect = document.getElementById('obat_id');

            if (!supplierSelect || !obatSelect) {
                return;
            }

            const filterObatBySupplier = () => {
                const selectedSupplierId = supplierSelect.value;

                for (const option of obatSelect.options) {
                    if (option.value === '') {
                        option.hidden = false;
                        continue;
                    }

                    option.hidden = selectedSupplierId !== '' && option.dataset.supplierId !== selectedSupplierId;
                }

                const selectedOption = obatSelect.options[obatSelect.selectedIndex];
                if (selectedOption && selectedOption.hidden) {
                    obatSelect.value = '';
                }
            };

            supplierSelect.addEventListener('change', filterObatBySupplier);
            filterObatBySupplier();
        })();
    </script>
@endsection
