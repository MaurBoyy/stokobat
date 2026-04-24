@csrf

<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label for="category_id" class="mb-1 block text-sm font-semibold">Kategori Obat</label>
        <select id="category_id" name="category_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" required>
            <option value="">Pilih kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $obat?->category_id ?? '') === (string) $category->id)>{{ $category->nama }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="supplier_id" class="mb-1 block text-sm font-semibold">Supplier</label>
        <select id="supplier_id" name="supplier_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" required>
            <option value="">Pilih supplier</option>
            @foreach ($suppliers as $supplier)
                <option value="{{ $supplier->id }}" @selected((string) old('supplier_id', $obat?->supplier_id ?? '') === (string) $supplier->id)>{{ $supplier->nama }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="nama" class="mb-1 block text-sm font-semibold">Nama Obat</label>
        <input type="text" id="nama" name="nama" value="{{ old('nama', $obat?->nama ?? '') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" required>
    </div>

    <div>
        <label for="satuan_id" class="mb-1 block text-sm font-semibold">Satuan</label>
        <select id="satuan_id" name="satuan_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" required>
            <option value="">Pilih satuan</option>
            @foreach ($satuans as $satuan)
                <option value="{{ $satuan->id }}" @selected((string) old('satuan_id', $obat?->satuan_id ?? '') === (string) $satuan->id)>{{ $satuan->nama }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="tanggal_kadaluarsa" class="mb-1 block text-sm font-semibold">Expired (Bulan/Tahun)</label>
        <input type="month" id="tanggal_kadaluarsa" name="tanggal_kadaluarsa" value="{{ old('tanggal_kadaluarsa', isset($obat) && $obat?->tanggal_kadaluarsa ? $obat->tanggal_kadaluarsa->format('Y-m') : '') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>

    <div class="sm:col-span-2">
        <label for="keterangan" class="mb-1 block text-sm font-semibold">Keterangan</label>
        <textarea id="keterangan" name="keterangan" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('keterangan', $obat?->keterangan ?? '') }}</textarea>
    </div>
</div>

<div class="mt-5 flex items-center gap-2">
    <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">{{ $submitLabel }}</button>
    <a href="{{ route('obat.index') }}" class="rounded-lg bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200">Batal</a>
</div>
