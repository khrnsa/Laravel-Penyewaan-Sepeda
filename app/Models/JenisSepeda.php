<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisSepeda extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'deskripsi',
        'harga_per_hari',
    ];

    protected $casts = [
        'harga_per_hari' => 'decimal:2',
    ];

    /**
     * Relasi dengan model Sepeda (one to many)
     */
    public function sepedas(): HasMany
    {
        return $this->hasMany(Sepeda::class);
    }
}
