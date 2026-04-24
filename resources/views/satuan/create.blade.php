@extends('layouts.app')

@section('content')
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
        <h1 class="text-2xl font-black tracking-tight text-slate-900">Tambah Satuan</h1>
        <form action="{{ route('satuan.store') }}" method="POST" class="mt-5">
            @php($satuan = null)
            @php($submitLabel = 'Simpan Satuan')
            @include('satuan._form')
        </form>
    </div>
@endsection