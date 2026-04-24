@extends('layouts.app')

@section('content')
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
        <h1 class="text-2xl font-black tracking-tight text-slate-900">Tambah Lokasi Rak</h1>
        <form action="{{ route('lokasi-rak.store') }}" method="POST" class="mt-5">
            @php($lokasiRak = null)
            @php($submitLabel = 'Simpan Lokasi Rak')
            @include('lokasi-rak._form')
        </form>
    </div>
@endsection