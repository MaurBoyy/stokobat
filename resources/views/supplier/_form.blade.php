@csrf

<div class="grid gap-4">
    <div>
        <label for="nama" class="mb-1 block text-sm font-semibold">Nama Supplier</label>
        <input type="text" id="nama" name="nama" value="{{ old('nama', $supplier->nama ?? '') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" required>
    </div>

    <div>
        <label for="alamat" class="mb-1 block text-sm font-semibold">Alamat</label>
        <textarea id="alamat" name="alamat" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('alamat', $supplier->alamat ?? '') }}</textarea>
    </div>

    <div>
        <label for="no_telepon" class="mb-1 block text-sm font-semibold">No Telepon</label>
        <input type="text" id="no_telepon" name="no_telepon" value="{{ old('no_telepon', $supplier->no_telepon ?? '') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>

    <div>
        <label for="keterangan" class="mb-1 block text-sm font-semibold">Keterangan</label>
        <textarea id="keterangan" name="keterangan" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('keterangan', $supplier->keterangan ?? '') }}</textarea>
    </div>
</div>

<div class="mt-5 flex items-center gap-2">
    <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">{{ $submitLabel }}</button>
    <a href="{{ route('supplier.index') }}" class="rounded-lg bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200">Batal</a>
</div>
