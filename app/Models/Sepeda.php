<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sepeda extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_seri',
        'jenis_sepeda_id',
        'status',
    ];

    /**
     * Relasi dengan model JenisSepeda (belongs to)
     */
    public function jenisSepeda(): BelongsTo
    {
        return $this->belongsTo(JenisSepeda::class);
    }

    /**
     * Relasi dengan model Penyewaan (one to many)
     */
    public function penyewaans(): HasMany
    {
        return $this->hasMany(Penyewaan::class);
    }

    /**
     * Scope untuk sepeda yang tersedia
     */
    public function scopeTersedia($query)
    {
        return $query->where('status', 'tersedia');
    }

    /**
     * Scope untuk sepeda yang sedang disewa
     */
    public function scopeDisewa($query)
    {
        return $query->where('status', 'disewa');
    }
}
