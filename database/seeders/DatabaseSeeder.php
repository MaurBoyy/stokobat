<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Category;
use App\Models\LokasiRak;
use App\Models\Obat;
use App\Models\Satuan;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'apoteker@maurbat.test'],
            [
                'name' => 'Apoteker',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_APOTEKER,
            ]
        );

        User::firstOrCreate(
            ['email' => 'asisten@maurbat.test'],
            [
                'name' => 'Asisten Apoteker',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_ASISTEN_APOTEKER,
            ]
        );

        Category::firstOrCreate(
            ['nama' => 'Umum'],
            ['keterangan' => 'Kategori obat umum']
        );

        Category::firstOrCreate(
            ['nama' => 'Antibiotik'],
            ['keterangan' => 'Kategori obat antibiotik']
        );

        $kategoriObatKeras = Category::firstOrCreate(
            ['nama' => 'Obat Keras'],
            ['keterangan' => 'Kategori obat keras']
        );

        $kategoriObatBebas = Category::firstOrCreate(
            ['nama' => 'Obat Bebas'],
            ['keterangan' => 'Kategori obat bebas']
        );

        $kategoriObatBebasTerbatas = Category::firstOrCreate(
            ['nama' => 'Obat Bebas Terbatas'],
            ['keterangan' => 'Kategori obat bebas terbatas']
        );

        $supplierUtama = Supplier::firstOrCreate(
            ['nama' => 'PT Sumber Sehat'],
            [
                'alamat' => 'Jl. Kesehatan No. 10',
                'no_telepon' => '081234567890',
                'keterangan' => 'Supplier utama',
            ]
        );

        Supplier::firstOrCreate(
            ['nama' => 'CV Farma Jaya'],
            [
                'alamat' => 'Jl. Apotek No. 22',
                'no_telepon' => '081298765432',
                'keterangan' => 'Supplier cadangan',
            ]
        );

        Satuan::firstOrCreate(['nama' => 'Strip'], ['keterangan' => 'Kemasan strip']);
        $satuanBox = Satuan::firstOrCreate(['nama' => 'Box'], ['keterangan' => 'Kemasan box']);
        $satuanBotol = Satuan::firstOrCreate(['nama' => 'Botol'], ['keterangan' => 'Kemasan botol']);
        $satuanPcs = Satuan::firstOrCreate(['nama' => 'Pcs'], ['keterangan' => 'Kemasan pcs']);

        $rakA1 = LokasiRak::firstOrCreate(['nama' => 'Rak A1'], ['keterangan' => 'Rak depan bagian atas']);
        $rakB1 = LokasiRak::firstOrCreate(['nama' => 'Rak B1'], ['keterangan' => 'Rak tengah bagian atas']);
        $rakC1 = LokasiRak::firstOrCreate(['nama' => 'Rak C1'], ['keterangan' => 'Rak belakang bagian bawah']);

        Obat::updateOrCreate(
            ['kode' => 'OBT001'],
            [
                'nama' => 'Paramer',
                'category_id' => $kategoriObatKeras->id,
                'supplier_id' => $supplierUtama->id,
                'satuan_id' => $satuanBox->id,
                'lokasi_rak_id' => $rakA1->id,
                'stok' => 200,
                'tanggal_kadaluarsa' => now()->addYear()->toDateString(),
                'keterangan' => 'Seed data tabel obat',
            ]
        );

        Obat::updateOrCreate(
            ['kode' => 'OBT002'],
            [
                'nama' => 'Aldos',
                'category_id' => $kategoriObatBebas->id,
                'supplier_id' => $supplierUtama->id,
                'satuan_id' => $satuanPcs->id,
                'lokasi_rak_id' => $rakB1->id,
                'stok' => 200,
                'tanggal_kadaluarsa' => now()->addYear()->toDateString(),
                'keterangan' => 'Seed data tabel obat',
            ]
        );

        Obat::updateOrCreate(
            ['kode' => 'OBT003'],
            [
                'nama' => 'Ikan',
                'category_id' => $kategoriObatBebasTerbatas->id,
                'supplier_id' => $supplierUtama->id,
                'satuan_id' => $satuanBotol->id,
                'lokasi_rak_id' => $rakC1->id,
                'stok' => 200,
                'tanggal_kadaluarsa' => now()->addYear()->toDateString(),
                'keterangan' => 'Seed data tabel obat',
            ]
        );
    }
}
