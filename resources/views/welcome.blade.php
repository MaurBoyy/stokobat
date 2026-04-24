<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Tailwind Test</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-950 text-white antialiased">
        <main class="mx-auto flex min-h-screen max-w-3xl items-center justify-center p-6">
            <section class="w-full rounded-2xl border border-white/15 bg-white/5 p-8 shadow-2xl backdrop-blur">
                <p class="inline-flex items-center rounded-full bg-emerald-500/20 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-emerald-300">
                    Tailwind Aktif
                </p>

                <h1 class="mt-4 text-4xl font-black leading-tight sm:text-5xl">
                    Test di welcome.blade.php berhasil
                </h1>

                <p class="mt-4 text-slate-200">
                    Kalau kartu ini tampil dengan background gelap, badge hijau, dan tombol gradient, berarti Tailwind dari Vite sudah jalan.
                </p>

                <button class="mt-6 rounded-xl bg-linear-to-r from-cyan-400 to-blue-600 px-5 py-3 font-semibold text-slate-950 shadow-lg shadow-cyan-500/30 transition hover:scale-105">
                    Tombol Uji Tailwind
                </button>
            </section>
        </main>
    </body>
</html>
