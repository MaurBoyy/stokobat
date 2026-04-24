@extends('layouts.app')

@section('content')
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
        <h1 class="text-2xl font-black tracking-tight text-slate-900">Edit Kategori</h1>
        <form action="{{ route('kategori.update', $kategori) }}" method="POST" class="mt-5">
            @method('PUT')
            @php($submitLabel = 'Update Kategori')
            @include('kategori._form')
        </form>
    </div>
@endsection
