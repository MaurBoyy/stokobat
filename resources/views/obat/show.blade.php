@extends('layouts.app')

@section('content')
    <div class="grid gap-5 lg:grid-cols-3">
        <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6 lg:col-span-2">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h1 class="text-2xl font-black tracking-tight text-slate-900">{{ $obat->nama }}</h1>
                    <p class="mt-1 text-sm text-slate-500">Kategori: <span class="font-semibold text-slate-700">{{ $obat->category?->nama ?? '-' }}</span> | Supplier: <span class="font-semibold text-slate-700">{{ $obat->supplier?->nama ?? '-' }}</span></p>
                </div>
                <div class="text-right">
                    <span class="rounded-full {{ $obat->stok <= 5 ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }} px-3 py-1 text-xs font-bold">
                        Stok: {{ $obat->stok }} {{ $obat->satuan?->nama ?? '-' }}
                    </span>
                </div>
            </div>

            <div class="mt-4 grid gap-3 text-sm sm:grid-cols-1">
                <div class="rounded-lg bg-slate-50 p-3">
                    <p class="text-slate-500">Kadaluarsa</p>
                    <p class="font-semibold">{{ optional($obat->tanggal_kadaluarsa)->format('m-Y') ?? '-' }}</p>
                </div>
            </div>

            <div class="mt-4 rounded-lg bg-slate-50 p-3 text-sm">
                <p class="text-slate-500">Keterangan</p>
                <p class="font-medium text-slate-700">{{ $obat->keterangan ?: '-' }}</p>
            </div>
        </section>

        <div class="space-y-5">
            <section class="rounded-2xl border border-amber-200 bg-amber-50/60 p-4 shadow-sm sm:p-6">
                <h2 class="text-lg font-black tracking-tight text-slate-900">Stok Opname</h2>
                <p class="mt-1 text-xs text-slate-600">Gunakan saat hasil hitung fisik berbeda dengan stok sistem. Sistem akan menyesuaikan stok otomatis.</p>

                <form action="{{ route('obat.stok-opname.store', $obat) }}" method="POST" class="mt-4 space-y-3">
                    @csrf
                    <div>
                        <label class="mb-1 block text-sm font-semibold">Stok Sistem Saat Ini</label>
                        <div class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                            {{ $obat->stok }} {{ $obat->satuan?->nama ?? '' }}
                        </div>
                    </div>

                    <div>
                        <label for="stok_fisik" class="mb-1 block text-sm font-semibold">Stok Fisik (Hasil Opname)</label>
                        <input type="number" id="stok_fisik" name="stok_fisik" min="0" value="{{ old('stok_fisik', $obat->stok) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" required>
                    </div>

                    <div>
                        <label for="catatan_opname" class="mb-1 block text-sm font-semibold">Catatan Opname</label>
                        <textarea id="catatan_opname" name="catatan" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="Contoh: Selisih karena stok rusak / salah hitung">{{ old('catatan') }}</textarea>
                    </div>

                    <button type="submit" class="w-full rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-amber-400">Simpan Stok Opname</button>
                </form>
            </section>
        </div>
    </div>

    <section class="mt-5 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
        <h2 class="text-lg font-black tracking-tight text-slate-900">Riwayat Mutasi</h2>

        <div class="mt-4 overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-left text-slate-600">
                        <th class="px-3 py-2">Tanggal</th>
                        <th class="px-3 py-2">Tipe</th>
                        <th class="px-3 py-2">Jumlah</th>
                        <th class="px-3 py-2">Supplier</th>
                        <th class="px-3 py-2">Batch Code</th>
                        <th class="px-3 py-2">Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($mutasiStoks as $mutasi)
                        <tr class="border-b border-slate-100">
                            <td class="px-3 py-2">{{ $mutasi->created_at->format('d-m-Y H:i') }}</td>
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
                            <td colspan="6" class="px-3 py-8 text-center text-slate-500">Belum ada mutasi stok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $mutasiStoks->links() }}
        </div>
    </section>
@endsection
