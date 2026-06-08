<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jabatan extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'nama',
        'slug',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    /**
     * Relasi: Jabatan dimiliki oleh banyak User.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'jabatan_id');
    }
}