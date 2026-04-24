<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Login - Manajemen Stok Obat</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-100 text-slate-800 antialiased">
        <div class="mx-auto flex min-h-screen w-full max-w-6xl items-center justify-center px-4 py-12 sm:px-6 lg:px-8">
            <div class="grid w-full max-w-4xl overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-xl lg:grid-cols-2">
                <div class="hidden bg-linear-to-br from-slate-950 via-slate-900 to-emerald-950 p-8 text-slate-100 lg:block">
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-emerald-300">Maurbat Clinic</p>
                    <h1 class="mt-4 text-3xl font-black leading-tight">Manajemen Stok Obat</h1>
                    <p class="mt-3 text-sm text-slate-300">Masuk sebagai apoteker atau asisten apoteker untuk mengelola dan mencetak laporan stok.</p>
                </div>

                <div class="p-6 sm:p-8">
                    <h2 class="text-2xl font-black tracking-tight text-slate-900">Login</h2>
                    <p class="mt-1 text-sm text-slate-500">Masukkan email dan password akun Anda.</p>

                    @if ($errors->any())
                        <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('login.attempt') }}" method="POST" class="mt-6 space-y-4">
                        @csrf
                        <div>
                            <label for="email" class="mb-1 block text-sm font-semibold text-slate-700">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-100" />
                        </div>
                        <div>
                            <label for="password" class="mb-1 block text-sm font-semibold text-slate-700">Password</label>
                            <input id="password" name="password" type="password" required class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-100" />
                        </div>
                        <label class="flex items-center gap-2 text-sm text-slate-600">
                            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-200" />
                            <span>Ingat saya</span>
                        </label>
                        <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl bg-emerald-500 px-4 py-3 text-sm font-bold text-slate-900 transition hover:bg-emerald-400">
                            Masuk
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </body>
</html>
