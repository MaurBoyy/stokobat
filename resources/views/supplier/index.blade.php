@extends('layouts.app')

@section('content')
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-black tracking-tight text-slate-900">Supplier</h1>
                <p class="mt-1 text-sm text-slate-500">Kelola master supplier obat.</p>
            </div>
            <a href="{{ route('supplier.create') }}" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Tambah Supplier</a>
        </div>

        <div class="mt-5 overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-left text-slate-600">
                        <th class="px-3 py-2">Nama</th>
                        <th class="px-3 py-2">Alamat</th>
                        <th class="px-3 py-2">No Telepon</th>
                        <th class="px-3 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($suppliers as $supplier)
                        <tr class="border-b border-slate-100">
                            <td class="px-3 py-2 font-medium text-slate-900">{{ $supplier->nama }}</td>
                            <td class="px-3 py-2">{{ $supplier->alamat ?: '-' }}</td>
                            <td class="px-3 py-2">{{ $supplier->no_telepon ?: '-' }}</td>
                            <td class="px-3 py-2">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('supplier.edit', $supplier) }}" class="rounded-md bg-amber-100 px-2 py-1 text-xs font-semibold text-amber-800 hover:bg-amber-200">Edit</a>
                                    <form action="{{ route('supplier.destroy', $supplier) }}" method="POST" onsubmit="return confirm('Hapus supplier ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-md bg-rose-100 px-2 py-1 text-xs font-semibold text-rose-800 hover:bg-rose-200">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-3 py-8 text-center text-slate-500">Belum ada supplier.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $suppliers->links() }}</div>
    </div>
@endsection
