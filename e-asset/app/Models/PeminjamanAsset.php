<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PeminjamanAsset extends Model
{
    use HasFactory, HasUuids;

    /**
     * Atribut yang bisa diisi.
     */
    protected $fillable = [
        'kode_pinjam',
        'barang_id',
        'pegawai_id',
        'disposisi_by',
        'qr',
        'foto', // Ini digunakan untuk Pakta Integritas
        'tgl_pinjam',
        'tgl_kembali',
        'status',
        'is_pinjam',
        'agreement_signed_at',
        'agreement_text', // Bisa juga untuk catatan
        'notes', // Untuk catatan penolakan
    ];

    /**
     * Tipe data casting.
     */
    protected $casts = [
        'tgl_pinjam' => 'date',
        'tgl_kembali' => 'date',
        'agreement_signed_at' => 'datetime',
        'is_pinjam' => 'boolean',
    ];

    /**
     * RELASI: Peminjaman ini milik satu Barang.
     */
    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    /**
     * RELASI: Peminjaman ini dilakukan oleh satu User (Pegawai).
     */
    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pegawai_id');
    }

    /**
     * RELASI: Peminjaman ini didisposisikan oleh satu User (Admin/Kabid).
     */
    public function disposisiOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disposisi_by');
    }

    /**
     * Relasi: Satu peminjaman memiliki banyak log histori.
     */
    public function logs(): HasMany
    {
        // Diurutkan dari yang terbaru
        return $this->hasMany(PeminjamanLog::class)->orderBy('created_at', 'desc');
    }
}