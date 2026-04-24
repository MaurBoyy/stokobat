@extends('layouts.app')

@section('content')
    @php
        $hasMasukFormErrors = $errors->has('obat_id') || $errors->has('jumlah') || $errors->has('tanggal_masuk') || $errors->has('tanggal_kadaluarsa_bulan');
    @endphp

    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
        <h1 class="text-2xl font-black tracking-tight text-slate-900">Obat Masuk</h1>

        <div class="mt-4">
            <button id="openObatMasukModal" type="button" class="inline-flex rounded-lg bg-blue-500 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-400">Masuk</button>
        </div>

        <form method="GET" action="{{ route('transaksi.obat-masuk') }}" class="mt-4 grid gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 md:grid-cols-2 lg:grid-cols-5">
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
                <a href="{{ route('transaksi.obat-masuk') }}" class="rounded bg-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-300">Reset</a>
            </div>
        </form>

        <div id="obatMasukModal" class="fixed inset-0 z-40 hidden items-center justify-center bg-slate-900/40 p-4">
            <div class="w-full max-w-2xl rounded-xl border border-slate-300 bg-white p-6 shadow-xl">
                <div class="flex items-center justify-end">
                    <button id="closeObatMasukModal" type="button" class="text-lg font-bold text-slate-700">X</button>
                </div>

                <form action="{{ route('transaksi.obat-masuk.store') }}" method="POST" class="grid gap-4 sm:grid-cols-2">
                    @csrf
                    <div>
                        <label for="masuk_obat_id" class="mb-1 block text-sm font-semibold">Nama Obat</label>
                        <select id="masuk_obat_id" name="obat_id" class="w-full rounded border border-slate-400 px-3 py-2 text-sm" required>
                            <option value="">Pilih obat</option>
                            @foreach ($obats as $obat)
                                <option
                                    value="{{ $obat->id }}"
                                    data-category-id="{{ $obat->category_id ?? '' }}"
                                    data-satuan-id="{{ $obat->satuan_id ?? '' }}"
                                    data-kategori="{{ $obat->category?->nama ?? '-' }}"
                                    data-satuan="{{ $obat->satuan?->nama ?? '-' }}"
                                    data-ed-month="{{ optional($obat->tanggal_kadaluarsa)->format('Y-m') ?? '' }}"
                                    data-ed="{{ optional($obat->tanggal_kadaluarsa)->format('m-Y') ?? '-' }}"
                                    @selected((string) old('obat_id') === (string) $obat->id)
                                >
                                    {{ $obat->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="masuk_tanggal_ed" class="mb-1 block text-sm font-semibold">Tanggal ED</label>
                        <input id="masuk_tanggal_ed" name="tanggal_kadaluarsa_bulan" type="month" value="{{ old('tanggal_kadaluarsa_bulan') }}" class="w-full rounded border border-slate-400 px-3 py-2 text-sm" required>
                    </div>

                    <div>
                        <label for="masuk_tanggal_masuk" class="mb-1 block text-sm font-semibold">Tanggal Masuk</label>
                        <input id="masuk_tanggal_masuk" name="tanggal_masuk" type="date" value="{{ old('tanggal_masuk', now()->format('Y-m-d')) }}" class="w-full rounded border border-slate-400 px-3 py-2 text-sm" required>
                    </div>

                    <div>
                        <label for="masuk_kategori" class="mb-1 block text-sm font-semibold">Kategori</label>
                        <select id="masuk_kategori" class="w-full rounded border border-slate-400 px-3 py-2 text-sm">
                            <option value="">Pilih kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="masuk_satuan" class="mb-1 block text-sm font-semibold">Satuan</label>
                        <select id="masuk_satuan" class="w-full rounded border border-slate-400 px-3 py-2 text-sm">
                            <option value="">Pilih satuan</option>
                            @foreach ($satuans as $satuan)
                                <option value="{{ $satuan->id }}">{{ $satuan->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="masuk_jumlah" class="mb-1 block text-sm font-semibold">Qty</label>
                        <input id="masuk_jumlah" name="jumlah" type="number" min="1" value="{{ old('jumlah', 1) }}" class="w-full rounded border border-slate-400 px-3 py-2 text-sm" required>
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
                        <th class="px-3 py-2">Tanggal Masuk</th>
                        <th class="px-3 py-2">Kategori</th>
                        <th class="px-3 py-2">Satuan</th>
                        <th class="px-3 py-2">Qty</th>
                        <th class="px-3 py-2">Tanggal ED</th>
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
                            <td class="px-3 py-2">{{ optional($mutasi->obat?->tanggal_kadaluarsa)->format('m-Y') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-3 py-8 text-center text-slate-500">Belum ada data obat masuk.</td>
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
            const modal = document.getElementById('obatMasukModal');
            const openBtn = document.getElementById('openObatMasukModal');
            const closeBtn = document.getElementById('closeObatMasukModal');
            const select = document.getElementById('masuk_obat_id');
            const kategoriInput = document.getElementById('masuk_kategori');
            const satuanInput = document.getElementById('masuk_satuan');
            const edInput = document.getElementById('masuk_tanggal_ed');

            const updateMeta = () => {
                const option = select.options[select.selectedIndex];
                kategoriInput.value = option?.dataset?.categoryId || '';
                satuanInput.value = option?.dataset?.satuanId || '';
                edInput.value = option?.dataset?.edMonth || '';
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

            @if ($hasMasukFormErrors)
                openModal();
            @endif
        })();
    </script>
@endsection
