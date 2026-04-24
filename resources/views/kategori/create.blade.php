@extends('layouts.app')

@section('content')
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
        <h1 class="text-2xl font-black tracking-tight text-slate-900">Tambah Kategori</h1>
        <form action="{{ route('kategori.store') }}" method="POST" class="mt-5">
            @php($kategori = null)
            @php($submitLabel = 'Simpan Kategori')
            @include('kategori._form')
        </form>
    </div>
@endsection
