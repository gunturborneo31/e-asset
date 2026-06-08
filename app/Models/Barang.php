<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'nama',
        'merek',
        'kode_barang',
        'slug',
        'tipe',
        'kondisi',
        'spesifikasi',
        'disposisi',
        'qr',
        'qr_image_path',
        'foto',
        'tgl_pinjam',
        'tgl_kembali',
        'status',
        'is_pinjam',
        'asal_usul',
        'asal_anggaran',
        'harga',
        'jumlah',
        'ket',
        'kode_asset_id',
        'created_by',
    ];

    protected $casts = [
        'tgl_pinjam' => 'date',
        'tgl_kembali' => 'date',
        'is_pinjam' => 'boolean',
        'harga' => 'decimal:2',
    ];

    /**
     * Relasi: Barang memiliki satu KodeAsset.
     */
    public function kodeAsset(): BelongsTo
    {
        return $this->belongsTo(KodeAsset::class, 'kode_asset_id');
    }

    /**
     * Relasi: Barang bisa memiliki banyak riwayat PeminjamanAsset.
     */
    public function peminjaman(): HasMany
    {
        return $this->hasMany(PeminjamanAsset::class, 'barang_id');
    }

    /**
     * Scope untuk memfilter barang yang tersedia.
     */
    public function scopeTersedia($query)
    {
        return $query->where('status', 'tersedia')->where('is_pinjam', 0);
    }

     /**
     * Relasi: Barang dibuat oleh User.
     */
    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}