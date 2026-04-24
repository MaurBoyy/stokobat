@extends('layouts.app')

@section('content')
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-2xl font-black tracking-tight text-slate-900">Daftar Obat</h1>

            <form method="GET" action="{{ route('obat.index') }}" class="flex w-full max-w-md gap-2">
                <input
                    type="text"
                    name="q"
                    value="{{ $q }}"
                    placeholder="Cari nama, satuan, kategori, supplier, atau lokasi rak"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none ring-slate-900/10 focus:border-slate-500 focus:ring"
                />
                <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">
                    Cari
                </button>
            </form>
        </div>

        <form method="GET" action="{{ route('obat.index') }}" class="mt-4 grid gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 md:grid-cols-2 lg:grid-cols-5">
            <div>
                <label for="filter_q" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-600">Cari</label>
                <input id="filter_q" type="text" name="q" value="{{ $q }}" class="w-full rounded border border-slate-300 px-3 py-2 text-sm" placeholder="Nama / kategori / supplier">
            </div>
            <div>
                <label for="filter_category_id" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-600">Kategori</label>
                <select id="filter_category_id" name="category_id" class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) ($filters['category_id'] ?? '') === (string) $category->id)>{{ $category->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="filter_supplier_id" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-600">Supplier</label>
                <select id="filter_supplier_id" name="supplier_id" class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Semua supplier</option>
                    @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" @selected((string) ($filters['supplier_id'] ?? '') === (string) $supplier->id)>{{ $supplier->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="filter_satuan_id" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-600">Satuan</label>
                <select id="filter_satuan_id" name="satuan_id" class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Semua satuan</option>
                    @foreach ($satuans as $satuan)
                        <option value="{{ $satuan->id }}" @selected((string) ($filters['satuan_id'] ?? '') === (string) $satuan->id)>{{ $satuan->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="filter_expired_month" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-600">Expired</label>
                <input id="filter_expired_month" type="month" name="expired_month" value="{{ $filters['expired_month'] ?? '' }}" class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="md:col-span-2 lg:col-span-5 flex items-center gap-2">
                <button type="submit" class="rounded bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Filter</button>
                <a href="{{ route('obat.index') }}" class="rounded bg-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-300">Reset</a>
            </div>
        </form>

        <div class="mt-5 overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-left text-slate-600">
                        <th class="px-3 py-2">Nama</th>
                        <th class="px-3 py-2">Kategori</th>
                        <th class="px-3 py-2">Supplier</th>
                        <th class="px-3 py-2">Stok</th>
                        <th class="px-3 py-2">Satuan</th>
                        <th class="px-3 py-2">Kadaluarsa</th>
                        <th class="px-3 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($obats as $obat)
                        <tr class="border-b border-slate-100">
                            <td class="px-3 py-2">{{ $obat->nama }}</td>
                            <td class="px-3 py-2">{{ $obat->category?->nama ?? '-' }}</td>
                            <td class="px-3 py-2">{{ $obat->supplier?->nama ?? '-' }}</td>
                            <td class="px-3 py-2">
                                <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $obat->stok <= 5 ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                                    {{ $obat->stok }}
                                </span>
                            </td>
                            <td class="px-3 py-2">{{ $obat->satuan?->nama ?? '-' }}</td>
                            <td class="px-3 py-2">{{ optional($obat->tanggal_kadaluarsa)->format('m-Y') ?? '-' }}</td>
                            <td class="px-3 py-2">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('obat.show', $obat) }}" class="rounded-md bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-200">Detail</a>
                                    <a href="{{ route('obat.edit', $obat) }}" class="rounded-md bg-amber-100 px-2 py-1 text-xs font-semibold text-amber-800 hover:bg-amber-200">Edit</a>
                                    <form action="{{ route('obat.destroy', $obat) }}" method="POST" onsubmit="return confirm('Hapus data obat ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-md bg-rose-100 px-2 py-1 text-xs font-semibold text-rose-800 hover:bg-rose-200">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-3 py-10 text-center text-slate-500">Data obat belum tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $obats->links() }}
        </div>
    </div>
@endsection
