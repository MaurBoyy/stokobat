@extends('layouts.app')

@section('content')
    @php
        $hasReturFormErrors = $errors->has('obat_id') || $errors->has('jumlah') || $errors->has('tanggal_retur');
    @endphp

    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
        <h1 class="text-2xl font-black tracking-tight text-slate-900">Retur Obat</h1>

        <div class="mt-4">
            <button id="openReturObatModal" type="button" class="inline-flex rounded-lg bg-amber-600 px-5 py-2 text-sm font-semibold text-white hover:bg-amber-500">Retur</button>
        </div>

        <form method="GET" action="{{ route('transaksi.retur-obat') }}" class="mt-4 grid gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 md:grid-cols-2 lg:grid-cols-5">
            <div>
                <label for="filter_obat_id" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-600">Obat</label>
                <select id="filter_obat_id" name="obat_id" class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Semua obat</option>
                    @foreach ($obats as $obat)
                        <option value="{{ $obat->id }}" @selected((string) ($filters['obat_id'] ?? '') === (string) $obat->id)>{{ $obat->nama }}</option>
                    @endforeach
                </select>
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
                <label for="filter_satuan_id" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-600">Satuan</label>
                <select id="filter_satuan_id" name="satuan_id" class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Semua satuan</option>
                    @foreach ($satuans as $satuan)
                        <option value="{{ $satuan->id }}" @selected((string) ($filters['satuan_id'] ?? '') === (string) $satuan->id)>{{ $satuan->nama }}</option>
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
            <div class="md:col-span-2 lg:col-span-5 flex items-center gap-2">
                <button type="submit" class="rounded bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Filter</button>
                <a href="{{ route('transaksi.retur-obat') }}" class="rounded bg-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-300">Reset</a>
            </div>
        </form>

        <div id="returObatModal" class="fixed inset-0 z-40 hidden items-center justify-center bg-slate-900/40 p-4">
            <div class="w-full max-w-2xl rounded-xl border border-slate-300 bg-white p-6 shadow-xl">
                <div class="flex items-center justify-end">
                    <button id="closeReturObatModal" type="button" class="text-lg font-bold text-slate-700">X</button>
                </div>

                <form action="{{ route('transaksi.retur-obat.store') }}" method="POST" class="grid gap-4 sm:grid-cols-2">
                    @csrf
                    <div>
                        <label for="retur_obat_id" class="mb-1 block text-sm font-semibold">Nama Obat</label>
                        <select id="retur_obat_id" name="obat_id" class="w-full rounded border border-slate-400 px-3 py-2 text-sm" required>
                            <option value="">Pilih obat</option>
                            @foreach ($obats as $obat)
                                <option
                                    value="{{ $obat->id }}"
                                    data-category-id="{{ $obat->category_id ?? '' }}"
                                    data-satuan-id="{{ $obat->satuan_id ?? '' }}"
                                    data-ed="{{ optional($obat->tanggal_kadaluarsa)->format('m-Y') ?? '-' }}"
                                    @selected((string) old('obat_id') === (string) $obat->id)
                                >
                                    {{ $obat->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="retur_tanggal_ed" class="mb-1 block text-sm font-semibold">Tanggal ED</label>
                        <input id="retur_tanggal_ed" type="text" class="w-full rounded border border-slate-400 px-3 py-2 text-sm" readonly>
                    </div>

                    <div>
                        <label for="retur_tanggal_retur" class="mb-1 block text-sm font-semibold">Tanggal Retur</label>
                        <input id="retur_tanggal_retur" name="tanggal_retur" type="date" value="{{ old('tanggal_retur', now()->format('Y-m-d')) }}" class="w-full rounded border border-slate-400 px-3 py-2 text-sm" required>
                    </div>

                    <div>
                        <label for="retur_jumlah" class="mb-1 block text-sm font-semibold">Qty</label>
                        <input id="retur_jumlah" name="jumlah" type="number" min="1" value="{{ old('jumlah', 1) }}" class="w-full rounded border border-slate-400 px-3 py-2 text-sm" required>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="retur_catatan" class="mb-1 block text-sm font-semibold">Alasan Retur</label>
                        <input id="retur_catatan" name="catatan" type="text" value="{{ old('catatan') }}" placeholder="Contoh: Kemasan rusak" class="w-full rounded border border-slate-400 px-3 py-2 text-sm">
                    </div>

                    <div class="sm:col-span-2 flex justify-end">
                        <button type="submit" class="rounded bg-blue-500 px-6 py-2 text-sm font-semibold text-white hover:bg-blue-400">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="mt-5 overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-left text-slate-600">
                        <th class="px-3 py-2">No.</th>
                        <th class="px-3 py-2">Nama Obat</th>
                        <th class="px-3 py-2">Tanggal Retur</th>
                        <th class="px-3 py-2">Kategori</th>
                        <th class="px-3 py-2">Satuan</th>
                        <th class="px-3 py-2">Qty</th>
                        <th class="px-3 py-2">Alasan Retur</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($mutasiStoks as $index => $mutasi)
                        <tr class="border-b border-slate-100">
                            <td class="px-3 py-2">{{ $mutasiStoks->firstItem() + $index }}</td>
                            <td class="px-3 py-2">{{ $mutasi->obat?->nama ?? '-' }}</td>
                            <td class="px-3 py-2">{{ $mutasi->created_at->format('d m Y') }}</td>
                            <td class="px-3 py-2">{{ $mutasi->obat?->category?->nama ?? '-' }}</td>
                            <td class="px-3 py-2">{{ $mutasi->obat?->satuan?->nama ?? '-' }}</td>
                            <td class="px-3 py-2 font-semibold">{{ $mutasi->jumlah }}</td>
                            <td class="px-3 py-2">{{ $mutasi->catatan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-3 py-8 text-center text-slate-500">Belum ada data retur obat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $mutasiStoks->links() }}
        </div>
    </div>

    <script>
        (function () {
            const modal = document.getElementById('returObatModal');
            const openBtn = document.getElementById('openReturObatModal');
            const closeBtn = document.getElementById('closeReturObatModal');
            const select = document.getElementById('retur_obat_id');
            const edInput = document.getElementById('retur_tanggal_ed');

            const updateMeta = () => {
                const option = select.options[select.selectedIndex];
                edInput.value = option?.dataset?.ed || '';
            };

            const openModal = () => {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                updateMeta();
            };

            const closeModal = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            };

            openBtn.addEventListener('click', openModal);
            closeBtn.addEventListener('click', closeModal);
            modal.addEventListener('click', (event) => {
                if (event.target === modal) {
                    closeModal();
                }
            });

            select.addEventListener('change', updateMeta);
            updateMeta();

            @if ($hasReturFormErrors)
                openModal();
            @endif
        })();
    </script>
@endsection
