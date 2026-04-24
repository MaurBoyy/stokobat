@extends('layouts.app')

@section('content')
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
        <h1 class="text-2xl font-black tracking-tight text-slate-900">Tambah Obat</h1>
        <p class="mt-1 text-sm text-slate-500">Isi data obat baru. Stok akan dicatat setelah obat tersimpan lewat mutasi stok.</p>

        <form action="{{ route('obat.store') }}" method="POST" class="mt-5">
            @php($obat = null)
            @php($submitLabel = 'Simpan Obat')
            @include('obat._form')
        </form>
    </div>
@endsection
