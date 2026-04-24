<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? 'Manajemen Stok Obat' }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-slate-100 text-slate-800 antialiased">
        @php
            $currentUser = auth()->user();
            $isApoteker = $currentUser?->role === \App\Models\User::ROLE_APOTEKER;
        @endphp
        <div class="min-h-screen">
            <aside class="hidden border-r border-slate-800 bg-linear-to-b from-slate-950 via-slate-950 to-slate-900 text-slate-200 xl:fixed xl:inset-y-0 xl:left-0 xl:block xl:w-62.5 xl:overflow-y-auto">
                <div class="border-b border-white/10 p-5">
                    <p class="text-sm font-semibold text-slate-300">Selamat Datang, {{ $currentUser?->name ?? 'Admin' }}</p>
                </div>

                <nav class="space-y-5 px-3 text-sm">
                    @if ($isApoteker)
                        <div>
                            <a href="{{ route('dashboard') }}" class="group flex items-center gap-2 rounded-lg px-3 py-2 {{ request()->routeIs('dashboard') ? 'bg-emerald-500/20 font-semibold text-emerald-200 ring-1 ring-emerald-400/30' : 'text-slate-300 hover:bg-white/10' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4 {{ request()->routeIs('dashboard') ? 'text-emerald-300' : 'text-slate-500 group-hover:text-slate-300' }}">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12a7.5 7.5 0 1 1 15 0c0 3.314-2.686 6-6 6h-3c-3.314 0-6-2.686-6-6Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5v9m-4.5-4.5h9" />
                                </svg>
                                <span>Dashboard</span>
                            </a>
                        </div>

                        <div>
                            <p class="px-3 pb-2 text-[10px] font-semibold uppercase tracking-[0.2em] text-slate-500">Master Data</p>
                            <a href="{{ route('satuan.index') }}" class="group flex items-center gap-2 rounded-lg px-3 py-2 {{ request()->routeIs('satuan.*') ? 'bg-emerald-500/20 font-semibold text-emerald-200 ring-1 ring-emerald-400/30' : 'text-slate-300 hover:bg-white/10' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4 {{ request()->routeIs('satuan.*') ? 'text-emerald-300' : 'text-slate-500 group-hover:text-slate-300' }}">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 8.25h12M6 12h12M6 15.75h7.5" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6.75h12v10.5H6z" />
                                </svg>
                                <span>Data Satuan Obat</span>
                            </a>
                            <a href="{{ route('kategori.index') }}" class="group flex items-center gap-2 rounded-lg px-3 py-2 {{ request()->routeIs('kategori.*') ? 'bg-emerald-500/20 font-semibold text-emerald-200 ring-1 ring-emerald-400/30' : 'text-slate-300 hover:bg-white/10' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4 {{ request()->routeIs('kategori.*') ? 'text-emerald-300' : 'text-slate-500 group-hover:text-slate-300' }}">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 7.5A2.25 2.25 0 0 1 6.75 5.25h10.5A2.25 2.25 0 0 1 19.5 7.5v9A2.25 2.25 0 0 1 17.25 18.75H6.75A2.25 2.25 0 0 1 4.5 16.5v-9Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 9.75h7.5M8.25 13.5h4.5" />
                                </svg>
                                <span>Kategori Obat</span>
                            </a>
                            <a href="{{ route('obat.index') }}" class="group mt-1 flex items-center gap-2 rounded-lg px-3 py-2 {{ request()->routeIs('obat.*') ? 'bg-emerald-500/20 font-semibold text-emerald-200 ring-1 ring-emerald-400/30' : 'text-slate-300 hover:bg-white/10' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4 {{ request()->routeIs('obat.*') ? 'text-emerald-300' : 'text-slate-500 group-hover:text-slate-300' }}">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5h7.5a3 3 0 0 1 3 3v9a3 3 0 0 1-3 3h-7.5a3 3 0 0 1-3-3v-9a3 3 0 0 1 3-3Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75h4.5m-2.25-2.25v4.5" />
                                </svg>
                                <span>Data Obat</span>
                            </a>
                            <a href="{{ route('supplier.index') }}" class="group mt-1 flex items-center gap-2 rounded-lg px-3 py-2 {{ request()->routeIs('supplier.*') ? 'bg-emerald-500/20 font-semibold text-emerald-200 ring-1 ring-emerald-400/30' : 'text-slate-300 hover:bg-white/10' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4 {{ request()->routeIs('supplier.*') ? 'text-emerald-300' : 'text-slate-500 group-hover:text-slate-300' }}">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 18.75h16.5" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18.75V9.75l6-4.5 6 4.5v9" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 18.75v-3.75h6v3.75" />
                                </svg>
                                <span>Data Suplair</span>
                            </a>
                            <a href="{{ route('transaksi.retur-obat') }}" class="group mt-1 flex items-center gap-2 rounded-lg px-3 py-2 {{ request()->routeIs('transaksi.retur-obat*') ? 'bg-emerald-500/20 font-semibold text-emerald-200 ring-1 ring-emerald-400/30' : 'text-slate-300 hover:bg-white/10' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4 {{ request()->routeIs('transaksi.retur-obat*') ? 'text-emerald-300' : 'text-slate-500 group-hover:text-slate-300' }}">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21c3.75-3.3 6-6.03 6-9a6 6 0 1 0-12 0c0 2.97 2.25 5.7 6 9Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 12.75a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3Z" />
                                </svg>
                                <span>Retur Obat</span>
                            </a>
                        </div>

                        <div>
                            <p class="px-3 pb-2 text-[10px] font-semibold uppercase tracking-[0.2em] text-slate-500">Transaksi</p>
                            <a href="{{ route('pemesanan-supplier.index') }}" class="group mb-1 flex items-center gap-2 rounded-lg px-3 py-2 {{ request()->routeIs('pemesanan-supplier.*') ? 'bg-emerald-500/20 font-semibold text-emerald-200 ring-1 ring-emerald-400/30' : 'text-slate-300 hover:bg-white/10' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4 {{ request()->routeIs('pemesanan-supplier.*') ? 'text-emerald-300' : 'text-slate-500 group-hover:text-slate-300' }}">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 6.75h15m-15 4.5h15m-15 4.5h9" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 16.5h3m0 0v-3m0 3-3-3" />
                                </svg>
                                <span>Pemesanan Supplier</span>
                            </a>
                            <a href="{{ route('transaksi.obat-masuk') }}" class="group flex items-center gap-2 rounded-lg px-3 py-2 {{ request()->routeIs('transaksi.obat-masuk') ? 'bg-emerald-500/20 font-semibold text-emerald-200 ring-1 ring-emerald-400/30' : 'text-slate-300 hover:bg-white/10' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4 {{ request()->routeIs('transaksi.obat-masuk') ? 'text-emerald-300' : 'text-slate-500 group-hover:text-slate-300' }}">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 12h13.5" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m12 5.25 6.75 6.75L12 18.75" />
                                </svg>
                                <span>Obat Masuk</span>
                            </a>
                            <a href="{{ route('transaksi.obat-keluar') }}" class="group mt-1 flex items-center gap-2 rounded-lg px-3 py-2 {{ request()->routeIs('transaksi.obat-keluar') ? 'bg-emerald-500/20 font-semibold text-emerald-200 ring-1 ring-emerald-400/30' : 'text-slate-300 hover:bg-white/10' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4 {{ request()->routeIs('transaksi.obat-keluar') ? 'text-emerald-300' : 'text-slate-500 group-hover:text-slate-300' }}">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 12h13.5" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m12 18.75 6.75-6.75L12 5.25" />
                                </svg>
                                <span>Obat Keluar</span>
                            </a>
                        </div>
                    @endif

                    <div>
                        <p class="px-3 pb-2 text-[10px] font-semibold uppercase tracking-[0.2em] text-slate-500">Laporan</p>
                        <a href="{{ route('laporan.mutasi') }}" class="group flex items-center gap-2 rounded-lg px-3 py-2 {{ request()->routeIs('laporan.*') ? 'bg-emerald-500/20 font-semibold text-emerald-200 ring-1 ring-emerald-400/30' : 'text-slate-300 hover:bg-white/10' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4 {{ request()->routeIs('laporan.*') ? 'text-emerald-300' : 'text-slate-500 group-hover:text-slate-300' }}">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 4.5h9l4.5 4.5v10.5a1.5 1.5 0 0 1-1.5 1.5h-12a1.5 1.5 0 0 1-1.5-1.5V6a1.5 1.5 0 0 1 1.5-1.5Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.25 4.5v4.5h4.5" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15.75h7.5M8.25 12h4.5" />
                            </svg>
                            <span>Laporan Transaksi Obat</span>
                        </a>
                        <a href="{{ route('stok-opname.index') }}" class="group mt-1 flex items-center gap-2 rounded-lg px-3 py-2 {{ request()->routeIs('stok-opname.*') ? 'bg-emerald-500/20 font-semibold text-emerald-200 ring-1 ring-emerald-400/30' : 'text-slate-300 hover:bg-white/10' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4 {{ request()->routeIs('stok-opname.*') ? 'text-emerald-300' : 'text-slate-500 group-hover:text-slate-300' }}">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 3.75h9l3 3v13.5H4.5V3.75h3Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6M12 9v6" />
                            </svg>
                            <span>Laporan Data Obat</span>
                        </a>
                    </div>
                </nav>
            </aside>

            <main class="xl:ml-62.5">
                <header class="border-b border-slate-200 bg-white/95 backdrop-blur">
                    <div class="mx-auto flex w-full max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-4 sm:px-6 lg:px-8">
                        <div>
                            <h1 class="text-lg font-black tracking-tight text-slate-900">{{ $headerTitle ?? 'Manajemen Stok Obat' }}</h1>
                            <p class="text-xs text-slate-500">{{ $headerSubtitle ?? 'Kontrol obat, supplier, dan pergerakan stok secara real-time' }}</p>
                        </div>

                        <div class="flex items-center gap-2 text-xs font-semibold sm:text-sm xl:hidden">
                            @if ($isApoteker)
                                <a href="{{ route('dashboard') }}" class="rounded-lg bg-slate-100 px-3 py-2 text-slate-700 hover:bg-slate-200">Dashboard</a>
                                <a href="{{ route('obat.index') }}" class="rounded-lg bg-slate-100 px-3 py-2 text-slate-700 hover:bg-slate-200">Obat</a>
                            @endif
                            <a href="{{ route('laporan.mutasi') }}" class="rounded-lg bg-slate-900 px-3 py-2 text-white hover:bg-slate-700">Laporan</a>
                        </div>

                        <details class="relative">
                            <summary class="flex cursor-pointer list-none items-center gap-2 rounded-lg bg-slate-100 px-3 py-2 hover:bg-slate-200">
                                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-800 text-xs font-bold text-white">
                                    {{ strtoupper(substr($currentUser?->name ?? 'U', 0, 1)) }}
                                </div>
                                <div class="text-right">
                                    <p class="text-xs font-bold text-slate-700">{{ $currentUser?->name }}</p>
                                    <p class="text-[11px] uppercase tracking-[0.12em] text-slate-500">{{ str_replace('_', ' ', $currentUser?->role ?? '-') }}</p>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-500" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.94a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" />
                                </svg>
                            </summary>

                            <div class="absolute right-0 z-20 mt-2 w-44 overflow-hidden rounded-xl border border-slate-200 bg-white py-1 shadow-lg">
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Edit Profile</a>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="block w-full px-4 py-2 text-left text-sm font-semibold text-rose-700 hover:bg-rose-50">Logout</button>
                                </form>
                            </div>
                        </details>
                    </div>
                </header>

                <div class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                    @if (session('success'))
                        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 shadow-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700 shadow-sm">
                            <p class="font-semibold">Ada kesalahan input:</p>
                            <ul class="mt-2 list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </body>
</html>
