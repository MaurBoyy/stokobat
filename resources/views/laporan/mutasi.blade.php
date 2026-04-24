@extends('layouts.app')

@section('content')
    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-2xl font-black tracking-tight text-slate-900">Laporan Mutasi Stok</h1>
            <div class="flex items-center gap-2">
                <a href="{{ route('laporan.mutasi.export.excel', request()->query()) }}" class="rounded-lg bg-emerald-600 px-3 py-2 text-xs font-semibold text-white hover:bg-emerald-700">Export Excel</a>
                <a href="{{ route('laporan.mutasi.export.pdf', request()->query()) }}" target="_blank" class="rounded-lg bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-700">Export PDF</a>
            </div>
        </div>

        <form method="GET" action="{{ route('laporan.mutasi') }}" class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
            <div>
                <label for="tanggal_awal" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Tanggal Awal</label>
                <input type="date" id="tanggal_awal" name="tanggal_awal" value="{{ $filters['tanggal_awal'] }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>

            <div>
                <label for="tanggal_akhir" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Tanggal Akhir</label>
                <input type="date" id="tanggal_akhir" name="tanggal_akhir" value="{{ $filters['tanggal_akhir'] }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>

            <div>
                <label for="tipe" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Tipe</label>
                <select id="tipe" name="tipe" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Semua</option>
                    <option value="masuk" @selected($filters['tipe'] === 'masuk')>Masuk</option>
                    <option value="keluar" @selected($filters['tipe'] === 'keluar')>Keluar</option>
                </select>
            </div>

            <div>
                <label for="obat_id" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Obat</label>
                <select id="obat_id" name="obat_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Semua obat</option>
                    @foreach ($obats as $obat)
                        <option value="{{ $obat->id }}" @selected((string) $filters['obat_id'] === (string) $obat->id)>{{ $obat->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="w-full rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Filter</button>
                <a href="{{ route('laporan.mutasi') }}" class="rounded-lg bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200">Reset</a>
            </div>
        </form>

        <div class="mt-4 grid gap-3 sm:grid-cols-2">
            <div class="rounded-lg bg-emerald-50 p-3 text-sm text-emerald-700">
                <p class="font-semibold">Total Barang Masuk</p>
                <p class="mt-1 text-xl font-extrabold">{{ $totalMasuk }}</p>
            </div>
            <div class="rounded-lg bg-amber-50 p-3 text-sm text-amber-700">
                <p class="font-semibold">Total Barang Keluar</p>
                <p class="mt-1 text-xl font-extrabold">{{ $totalKeluar }}</p>
            </div>
        </div>

        <div class="mt-4 overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-left text-slate-600">
                        <th class="px-3 py-2">Tanggal</th>
                        <th class="px-3 py-2">Obat</th>
                        <th class="px-3 py-2">Tipe</th>
                        <th class="px-3 py-2">Jumlah</th>
                        <th class="px-3 py-2">Supplier</th>
                        <th class="px-3 py-2">Batch</th>
                        <th class="px-3 py-2">Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($mutasiStoks as $mutasi)
                        <tr class="border-b border-slate-100">
                            <td class="px-3 py-2">{{ $mutasi->created_at->format('d-m-Y H:i') }}</td>
                            <td class="px-3 py-2">{{ $mutasi->obat?->nama ?? '-' }}</td>
                            <td class="px-3 py-2">
                                <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $mutasi->tipe === 'masuk' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ strtoupper($mutasi->tipe) }}
                                </span>
                            </td>
                            <td class="px-3 py-2">{{ $mutasi->jumlah }}</td>
                            <td class="px-3 py-2">{{ $mutasi->supplier?->nama ?? '-' }}</td>
                            <td class="px-3 py-2">{{ $mutasi->batch_code ?: '-' }}</td>
                            <td class="px-3 py-2">{{ $mutasi->catatan ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-3 py-8 text-center text-slate-500">Data mutasi tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $mutasiStoks->links() }}</div>
    </section>
@endsection
