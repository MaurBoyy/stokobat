@extends('layouts.app')

@section('content')
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-emerald-700">Overview</p>
                <h2 class="mt-2 text-3xl font-black tracking-tight text-slate-900">Dashboard Stok Obat</h2>
                <p class="mt-2 text-sm text-slate-600">
                    Hari ini ada {{ $stokMasukHariIni }} barang masuk dan {{ $stokKeluarHariIni }} barang keluar.
                </p>
            </div>
            <a href="{{ route('laporan.mutasi') }}" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">
                Lihat Analitik
            </a>
        </div>
    </section>

    <section class="mt-4 rounded-2xl border border-rose-200 bg-rose-50 p-5 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-rose-700">Notifikasi</p>
                <h2 class="mt-1 text-lg font-black tracking-tight text-rose-950">Obat yang perlu diperhatikan</h2>
            </div>
            <span class="rounded-full bg-white px-3 py-1 text-xs font-bold text-rose-700 ring-1 ring-rose-200">
                {{ $obatStokMenipis + $obatHampirKadaluarsa->count() }} peringatan aktif
            </span>
        </div>

        <div class="mt-4 grid gap-4 lg:grid-cols-2">
            <div class="rounded-2xl border border-rose-200 bg-white p-4">
                <div class="flex items-center justify-between">
                    <h3 class="font-bold text-rose-900">Stok Menipis</h3>
                    <span class="rounded-full bg-rose-100 px-2 py-1 text-xs font-bold text-rose-700">{{ $obatStokRendah->count() }} item</span>
                </div>
                <div class="mt-3 space-y-2">
                    @forelse ($obatStokRendah as $item)
                        <div class="flex items-center justify-between rounded-xl bg-rose-50 px-3 py-2 text-sm">
                            <div>
                                <a href="{{ route('obat.show', $item) }}" class="font-semibold text-slate-800 hover:underline">{{ $item->nama }}</a>
                                <p class="text-xs text-slate-500">Stok tersisa {{ $item->stok }} {{ $item->satuan?->nama ?? '-' }}</p>
                            </div>
                            <span class="rounded-full bg-rose-100 px-2 py-1 text-xs font-bold text-rose-700">Mau habis</span>
                        </div>
                    @empty
                        <p class="rounded-lg bg-emerald-50 px-3 py-2 text-sm text-emerald-700">Tidak ada obat dengan stok rendah.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-2xl border border-amber-200 bg-white p-4">
                <div class="flex items-center justify-between">
                    <h3 class="font-bold text-amber-900">Kadaluarsa Dekat</h3>
                    <span class="rounded-full bg-amber-100 px-2 py-1 text-xs font-bold text-amber-700">{{ $obatHampirKadaluarsa->count() }} item</span>
                </div>
                <div class="mt-3 space-y-2">
                    @forelse ($obatHampirKadaluarsa as $entry)
                        <div class="flex items-center justify-between rounded-xl bg-amber-50 px-3 py-2 text-sm">
                            <div>
                                <a href="{{ route('obat.show', $entry['item']) }}" class="font-semibold text-slate-800 hover:underline">{{ $entry['item']->nama }}</a>
                                <p class="text-xs text-slate-500">Kadaluarsa {{ optional($entry['item']->tanggal_kadaluarsa)->format('d-m-Y') }}</p>
                            </div>
                            <span class="rounded-full bg-amber-100 px-2 py-1 text-xs font-bold text-amber-700">
                                {{ $entry['days_left'] }} hari lagi
                            </span>
                        </div>
                    @empty
                        <p class="rounded-lg bg-emerald-50 px-3 py-2 text-sm text-emerald-700">Tidak ada obat yang mendekati kadaluarsa.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <section class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm ring-1 ring-slate-100">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Obat</p>
            <p class="mt-2 text-3xl font-black text-slate-900">{{ $totalObat }}</p>
            <p class="mt-1 text-xs text-slate-500">Kategori {{ $totalKategori }} | Supplier {{ $totalSupplier }}</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm ring-1 ring-slate-100">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Stok Aktif</p>
            <p class="mt-2 text-3xl font-black text-slate-900">{{ $totalStok }}</p>
            <p class="mt-1 text-xs text-rose-600">{{ $obatStokMenipis }} item stok menipis</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm ring-1 ring-slate-100">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Mutasi Bulan Ini</p>
            <p class="mt-2 text-3xl font-black text-slate-900">{{ $mutasiBulanIni }}</p>
            <p class="mt-1 text-xs text-slate-500">Masuk {{ $stokMasukHariIni }} | Keluar {{ $stokKeluarHariIni }} (hari ini)</p>
        </div>
    </section>

    <section class="mt-4 grid gap-4 lg:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm ring-1 ring-slate-100 lg:col-span-2">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-slate-900">Tren Mutasi 6 Bulan</h2>
                <p class="text-xs text-slate-500">Masuk vs Keluar</p>
            </div>
            <div class="mt-4 grid grid-cols-6 items-end gap-3">
                @foreach ($monthlyStats as $item)
                    @php
                        $masukHeight = $maxMasuk > 0 ? max(8, (int) round(($item['masuk'] / $maxMasuk) * 120)) : 8;
                        $keluarHeight = $maxKeluar > 0 ? max(8, (int) round(($item['keluar'] / $maxKeluar) * 120)) : 8;
                    @endphp
                    <div class="space-y-2 text-center">
                        <div class="mx-auto flex h-32 w-10 items-end justify-center gap-1">
                            <span class="w-4 rounded-t bg-emerald-500" style="height: {{ $masukHeight }}px" title="Masuk: {{ $item['masuk'] }}"></span>
                            <span class="w-4 rounded-t bg-amber-400" style="height: {{ $keluarHeight }}px" title="Keluar: {{ $item['keluar'] }}"></span>
                        </div>
                        <p class="text-xs font-semibold text-slate-600">{{ $item['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm ring-1 ring-slate-100">
            <h2 class="text-lg font-bold text-slate-900">Prioritas</h2>
            <div class="mt-4 space-y-3 text-sm">
                <div class="rounded-lg bg-rose-50 p-3 text-rose-700">
                    <p class="font-semibold">Stok Menipis</p>
                    <p class="text-xs">{{ $obatStokMenipis }} item butuh restock</p>
                </div>
                <div class="rounded-lg bg-amber-50 p-3 text-amber-700">
                    <p class="font-semibold">Hampir Kadaluarsa</p>
                    <p class="text-xs">{{ $obatHampirKadaluarsa->count() }} item <= 30 hari</p>
                </div>
                <a href="{{ route('laporan.mutasi') }}" class="inline-block rounded-lg bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-700">
                    Cek Laporan Lengkap
                </a>
            </div>
        </div>
    </section>

    <section class="mt-4 grid gap-4 lg:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm ring-1 ring-slate-100">
            <h2 class="text-lg font-bold text-slate-900">Obat Stok Rendah</h2>
            <div class="mt-3 space-y-2">
                @forelse ($obatStokRendah as $item)
                    <div class="flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2 text-sm">
                        <div>
                            <a href="{{ route('obat.show', $item) }}" class="font-semibold text-slate-700 hover:underline">{{ $item->nama }}</a>
                            <p class="text-xs text-slate-500">Perlu restock segera</p>
                        </div>
                        <span class="rounded-full bg-rose-100 px-2 py-1 text-xs font-bold text-rose-700">{{ $item->stok }} {{ $item->satuan?->nama ?? '-' }}</span>
                    </div>
                @empty
                    <p class="rounded-lg bg-emerald-50 px-3 py-2 text-sm text-emerald-700">Semua stok dalam kondisi aman.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm ring-1 ring-slate-100">
            <h2 class="text-lg font-bold text-slate-900">Hampir Kadaluarsa</h2>
            <div class="mt-3 space-y-2">
                @forelse ($obatHampirKadaluarsa as $entry)
                    <div class="flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2 text-sm">
                        <div>
                            <a href="{{ route('obat.show', $entry['item']) }}" class="font-semibold text-slate-700 hover:underline">{{ $entry['item']->nama }}</a>
                            <p class="text-xs text-slate-500">Kadaluarsa {{ optional($entry['item']->tanggal_kadaluarsa)->format('d-m-Y') }}</p>
                        </div>
                        <span class="rounded-full bg-amber-100 px-2 py-1 text-xs font-bold text-amber-700">{{ $entry['days_left'] }} hari</span>
                    </div>
                @empty
                    <p class="rounded-lg bg-emerald-50 px-3 py-2 text-sm text-emerald-700">Tidak ada obat yang mendekati kadaluarsa.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="mt-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm ring-1 ring-slate-100">
        <div class="flex items-center justify-between gap-3">
            <h2 class="text-lg font-bold text-slate-900">Aktivitas Mutasi Terbaru</h2>
            <a href="{{ route('laporan.mutasi') }}" class="rounded-lg bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-200">Buka Laporan</a>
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
                    </tr>
                </thead>
                <tbody>
                    @forelse ($mutasiTerbaru as $mutasi)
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-3 py-8 text-center text-slate-500">Belum ada data mutasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
