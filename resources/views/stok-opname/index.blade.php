@extends('layouts.app')

@section('content')
    @php
        $isApoteker = auth()->user()?->role === \App\Models\User::ROLE_APOTEKER;
    @endphp

    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-black tracking-tight text-slate-900">Riwayat Stok Opname</h1>
                <p class="mt-1 text-sm text-slate-500">Pantau hasil penyesuaian stok fisik terhadap stok sistem.</p>
            </div>
        </div>

        @if ($isApoteker)
            <form method="POST" action="{{ route('stok-opname.store') }}" class="mt-4 grid gap-3 rounded-xl border border-amber-200 bg-amber-50/60 p-4 md:grid-cols-2 lg:grid-cols-5">
                @csrf
                <div class="lg:col-span-2">
                    <label for="input_obat_id" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-600">Obat</label>
                    <select id="input_obat_id" name="obat_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" required>
                        <option value="">Pilih obat</option>
                        @foreach ($obats as $obat)
                            <option value="{{ $obat->id }}" data-stok="{{ $obat->stok }}" data-satuan="{{ $obat->satuan?->nama ?? '' }}" @selected((string) old('obat_id') === (string) $obat->id)>
                                {{ $obat->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="stok_sistem_preview" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-600">Stok Sistem</label>
                    <input id="stok_sistem_preview" type="text" class="w-full rounded-lg border border-slate-300 bg-slate-100 px-3 py-2 text-sm" readonly>
                </div>
                <div>
                    <label for="stok_fisik" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-600">Stok Fisik</label>
                    <input id="stok_fisik" name="stok_fisik" type="number" min="0" value="{{ old('stok_fisik') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" required>
                </div>
                <div>
                    <label for="selisih_preview" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-600">Selisih</label>
                    <input id="selisih_preview" type="text" class="w-full rounded-lg border border-slate-300 bg-slate-100 px-3 py-2 text-sm" readonly>
                </div>
                <div class="lg:col-span-4">
                    <label for="catatan" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-600">Catatan</label>
                    <input id="catatan" name="catatan" type="text" value="{{ old('catatan') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="Catatan opname (opsional)">
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="w-full rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-amber-400">Simpan Opname</button>
                </div>
            </form>
        @endif

        <form method="GET" class="mt-4 grid gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3 sm:grid-cols-[1fr_auto]">
            <div>
                <label for="obat_id" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Filter Obat</label>
                <select id="obat_id" name="obat_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Semua obat</option>
                    @foreach ($obats as $obat)
                        <option value="{{ $obat->id }}" @selected((string) ($filters['obat_id'] ?? '') === (string) $obat->id)>{{ $obat->nama }} ({{ $obat->kode }})</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Terapkan</button>
                <a href="{{ route('stok-opname.index') }}" class="rounded-lg bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200">Reset</a>
            </div>
        </form>

        <div class="mt-5 overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-left text-slate-600">
                        <th class="px-3 py-2">Tanggal</th>
                        <th class="px-3 py-2">Obat</th>
                        <th class="px-3 py-2">Stok Sistem</th>
                        <th class="px-3 py-2">Stok Fisik</th>
                        <th class="px-3 py-2">Selisih</th>
                        <th class="px-3 py-2">Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($stokOpnames as $item)
                        <tr class="border-b border-slate-100">
                            <td class="px-3 py-2">{{ $item->created_at->format('d-m-Y H:i') }}</td>
                            <td class="px-3 py-2 font-medium text-slate-900">{{ $item->obat?->nama ?? '-' }}</td>
                            <td class="px-3 py-2">{{ $item->stok_sistem }} {{ $item->obat?->satuan?->nama ?? '' }}</td>
                            <td class="px-3 py-2">{{ $item->stok_fisik }} {{ $item->obat?->satuan?->nama ?? '' }}</td>
                            <td class="px-3 py-2">
                                <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $item->selisih > 0 ? 'bg-emerald-100 text-emerald-700' : ($item->selisih < 0 ? 'bg-rose-100 text-rose-700' : 'bg-slate-100 text-slate-700') }}">
                                    {{ $item->selisih > 0 ? '+' . $item->selisih : $item->selisih }}
                                </span>
                            </td>
                            <td class="px-3 py-2">{{ $item->catatan ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-3 py-8 text-center text-slate-500">Belum ada data stok opname.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $stokOpnames->links() }}</div>
    </div>

    @if ($isApoteker)
        <script>
            (function () {
                const obatSelect = document.getElementById('input_obat_id');
                const stokSistemPreview = document.getElementById('stok_sistem_preview');
                const stokFisikInput = document.getElementById('stok_fisik');
                const selisihPreview = document.getElementById('selisih_preview');

                const updatePreview = () => {
                    const selectedOption = obatSelect.options[obatSelect.selectedIndex];
                    const stokSistem = Number(selectedOption?.dataset?.stok || 0);
                    const satuan = selectedOption?.dataset?.satuan || '';
                    const stokFisik = Number(stokFisikInput.value || 0);
                    const selisih = stokFisik - stokSistem;

                    stokSistemPreview.value = `${stokSistem} ${satuan}`.trim();
                    selisihPreview.value = `${selisih > 0 ? '+' : ''}${selisih} ${satuan}`.trim();
                };

                obatSelect.addEventListener('change', updatePreview);
                stokFisikInput.addEventListener('input', updatePreview);
                updatePreview();
            })();
        </script>
    @endif
@endsection
