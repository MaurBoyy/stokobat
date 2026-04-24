<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MutasiStok;
use App\Models\Obat;
use App\Models\Supplier;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();
        $now = Carbon::now();

        $totalObat = Obat::count();
        $totalStok = (int) Obat::sum('stok');
        $obatStokMenipis = Obat::where('stok', '<=', 5)->count();
        $totalKategori = Category::count();
        $totalSupplier = Supplier::count();

        $stokMasukHariIni = (int) MutasiStok::where('tipe', 'masuk')
            ->whereDate('created_at', $today)
            ->sum('jumlah');

        $stokKeluarHariIni = (int) MutasiStok::where('tipe', 'keluar')
            ->whereDate('created_at', $today)
            ->sum('jumlah');

        $mutasiBulanIni = (int) MutasiStok::whereMonth('created_at', $now->month)
            ->whereYear('created_at', $now->year)
            ->count();

        $obatHampirKadaluarsa = Obat::query()
            ->whereNotNull('tanggal_kadaluarsa')
            ->whereDate('tanggal_kadaluarsa', '<=', $now->copy()->addDays(30))
            ->orderBy('tanggal_kadaluarsa')
            ->limit(6)
            ->get()
            ->map(function (Obat $obat) use ($now) {
                return [
                    'item' => $obat,
                    'days_left' => max(0, $now->copy()->startOfDay()->diffInDays($obat->tanggal_kadaluarsa->copy()->startOfDay(), false)),
                ];
            });

        $obatStokRendah = Obat::query()
            ->where('stok', '<=', 5)
            ->orderBy('stok')
            ->limit(6)
            ->get();

        $monthlyStats = collect(range(5, 0))->map(function (int $offset) use ($now) {
            $month = $now->copy()->subMonths($offset);

            return [
                'label' => $month->isoFormat('MMM'),
                'masuk' => (int) MutasiStok::query()
                    ->where('tipe', 'masuk')
                    ->whereMonth('created_at', $month->month)
                    ->whereYear('created_at', $month->year)
                    ->sum('jumlah'),
                'keluar' => (int) MutasiStok::query()
                    ->where('tipe', 'keluar')
                    ->whereMonth('created_at', $month->month)
                    ->whereYear('created_at', $month->year)
                    ->sum('jumlah'),
            ];
        });

        $mutasiTerbaru = MutasiStok::query()
            ->with(['obat', 'supplier'])
            ->latest()
            ->limit(10)
            ->get();

        $maxMasuk = (int) $monthlyStats->max('masuk');
        $maxKeluar = (int) $monthlyStats->max('keluar');

        return view('dashboard.index', compact(
            'totalObat',
            'totalStok',
            'obatStokMenipis',
            'totalKategori',
            'totalSupplier',
            'stokMasukHariIni',
            'stokKeluarHariIni',
            'mutasiBulanIni',
            'obatHampirKadaluarsa',
            'obatStokRendah',
            'monthlyStats',
            'maxMasuk',
            'maxKeluar',
            'mutasiTerbaru'
        ));
    }
}
