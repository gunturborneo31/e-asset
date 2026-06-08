<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasUuids;

    /**
     * Atribut yang bisa diisi secara massal.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama',
        'username',
        'email',
        'password',
        'bidang',
        'pangkat_golongan',
        'jabatan_id',
        'role',
        'status',
    ];

    /**
     * Atribut yang harus disembunyikan saat serialisasi.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Atribut yang harus di-cast.
     *
     * @var array<string, string>
     */
    // PERBAIKAN: Sebelumnya ada double '=' di sini
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'status' => 'boolean',
    ];

    /**
     * Relasi: User memiliki satu Jabatan.
     */
    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class, 'jabatan_id');
    }

    /**
     * Relasi: User (sebagai pegawai) bisa memiliki banyak PeminjamanAsset.
     */
    public function peminjaman(): HasMany
    {
        return $this->hasMany(PeminjamanAsset::class, 'pegawai_id');
    }

    /**
     * Relasi: User (sebagai admin/kabid) bisa mendisposisikan banyak PeminjamanAsset.
     */
    public function disposisi(): HasMany
    {
        return $this->hasMany(PeminjamanAsset::class, 'disposisi_by');
    }

    /**
     * Cek apakah user adalah Superadmin.
     */
    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }

    /**
     * Cek apakah user adalah Kepala Bidang (Admin Bidang).
     */
    public function isAdminBidang(): bool
    {
        return $this->role === 'kepala_bidang';
    }
}