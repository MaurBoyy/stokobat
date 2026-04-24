@extends('layouts.app')

@section('content')
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
        <h1 class="text-2xl font-black tracking-tight text-slate-900">Edit Obat</h1>
        <p class="mt-1 text-sm text-slate-500">Perbarui informasi obat. Stok tetap dikelola lewat mutasi di halaman detail.</p>

        <form action="{{ route('obat.update', $obat) }}" method="POST" class="mt-5">
            @method('PUT')
            @php($submitLabel = 'Update Obat')
            @include('obat._form')
        </form>
    </div>
@endsection
