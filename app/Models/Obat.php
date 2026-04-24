<?php

namespace App\Models;

use App\Models\Category;
use App\Models\LokasiRak;
use App\Models\Supplier;
use App\Models\Satuan;
use App\Models\StokOpname;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Obat extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode',
        'category_id',
        'supplier_id',
        'satuan_id',
        'lokasi_rak_id',
        'nama',
        'stok',
        'tanggal_kadaluarsa',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_kadaluarsa' => 'date',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function satuan(): BelongsTo
    {
        return $this->belongsTo(Satuan::class);
    }

    public function lokasiRak(): BelongsTo
    {
        return $this->belongsTo(LokasiRak::class, 'lokasi_rak_id');
    }

    public function mutasiStoks(): HasMany
    {
        return $this->hasMany(MutasiStok::class)->latest();
    }

    public function stokOpnames(): HasMany
    {
        return $this->hasMany(StokOpname::class)->latest();
    }
}
