<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MutasiStokController;
use App\Http\Controllers\StokOpnameController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\PemesananSupplierController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\SupplierController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::middleware('guest')->group(function () {
	Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
	Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
	Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
	Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
	Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
	Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

	Route::get('/', function () {
		if (auth()->user()?->role === User::ROLE_ASISTEN_APOTEKER) {
			return redirect()->route('laporan.mutasi');
		}

		return redirect()->route('dashboard');
	})->name('home');

	Route::middleware('role:' . User::ROLE_APOTEKER)->group(function () {
		Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
		Route::post('laporan/stok-opname', [StokOpnameController::class, 'storeFromIndex'])->name('stok-opname.store');
		Route::get('pemesanan-supplier', [PemesananSupplierController::class, 'index'])->name('pemesanan-supplier.index');
		Route::get('pemesanan-supplier/export/pdf', [PemesananSupplierController::class, 'exportPdf'])->name('pemesanan-supplier.export.pdf');
		Route::post('pemesanan-supplier', [PemesananSupplierController::class, 'store'])->name('pemesanan-supplier.store');
		Route::patch('pemesanan-supplier/{pemesananSupplier}/status', [PemesananSupplierController::class, 'updateStatus'])->name('pemesanan-supplier.status.update');
		Route::delete('pemesanan-supplier/{pemesananSupplier}', [PemesananSupplierController::class, 'destroy'])->name('pemesanan-supplier.destroy');
		Route::get('/transaksi/obat-masuk', [MutasiStokController::class, 'obatMasuk'])->name('transaksi.obat-masuk');
		Route::post('/transaksi/obat-masuk', [MutasiStokController::class, 'storeObatMasuk'])->name('transaksi.obat-masuk.store');
		Route::get('/transaksi/obat-keluar', [MutasiStokController::class, 'obatKeluar'])->name('transaksi.obat-keluar');
		Route::post('/transaksi/obat-keluar', [MutasiStokController::class, 'storeObatKeluar'])->name('transaksi.obat-keluar.store');
		Route::get('/transaksi/retur-obat', [MutasiStokController::class, 'returObat'])->name('transaksi.retur-obat');
		Route::post('/transaksi/retur-obat', [MutasiStokController::class, 'storeReturObat'])->name('transaksi.retur-obat.store');
		Route::resource('kategori', CategoryController::class)->except(['show']);
		Route::resource('supplier', SupplierController::class)->except(['show']);
		Route::resource('satuan', SatuanController::class)->except(['show']);
		Route::resource('obat', ObatController::class);
		Route::post('obat/{obat}/mutasi-stok', [MutasiStokController::class, 'store'])->name('obat.mutasi-stok.store');
		Route::post('obat/{obat}/stok-opname', [StokOpnameController::class, 'store'])->name('obat.stok-opname.store');
	});

	Route::middleware('role:' . User::ROLE_APOTEKER . ',' . User::ROLE_ASISTEN_APOTEKER)->group(function () {
		Route::get('laporan/mutasi', [MutasiStokController::class, 'report'])->name('laporan.mutasi');
		Route::get('laporan/stok-opname', [StokOpnameController::class, 'index'])->name('stok-opname.index');
		Route::get('laporan/mutasi/export/excel', [MutasiStokController::class, 'exportExcel'])->name('laporan.mutasi.export.excel');
		Route::get('laporan/mutasi/export/pdf', [MutasiStokController::class, 'exportPdf'])->name('laporan.mutasi.export.pdf');
	});
});
