<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KodeAsset extends Model
{
    use HasFactory;

    // Tidak menggunakan HasUuids karena ID-nya integer (bigint unsigned)

    protected $fillable = [
        'kode',
        'tipe', // kode_1, kode_2, dst.
        'nama',
        'keterangan',
    ];

    /**
     * Relasi: KodeAsset bisa digunakan oleh banyak Barang.
     */
    public function barangs(): HasMany
    {
        return $this->hasMany(Barang::class, 'kode_asset_id');
    }
}