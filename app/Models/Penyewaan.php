<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Penyewaan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'sepeda_id',
        'tanggal_penyewaan',
        'tanggal_pengembalian',
        'harga_per_hari',
        'jumlah_hari',
        'total_bayar',
        'status',
    ];

    protected $casts = [
        'tanggal_penyewaan' => 'datetime',
        'tanggal_pengembalian' => 'datetime',
        'harga_per_hari' => 'decimal:2',
        'total_bayar' => 'decimal:2',
    ];

    /**
     * Relasi dengan model User (belongs to)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi dengan model Sepeda (belongs to)
     */
    public function sepeda(): BelongsTo
    {
        return $this->belongsTo(Sepeda::class);
    }

    /**
     * Hitung total bayar berdasarkan jumlah hari dan harga per hari
     */
    public function hitungTotalBayar(): void
    {
        if ($this->tanggal_pengembalian) {
            $this->jumlah_hari = $this->tanggal_penyewaan->diffInDays($this->tanggal_pengembalian);
            if ($this->jumlah_hari == 0) {
                $this->jumlah_hari = 1;
            }
            $this->total_bayar = $this->harga_per_hari * $this->jumlah_hari;
        }
    }

    /**
     * Scope untuk penyewaan yang sedang berlangsung
     */
    public function scopeSedangDisewa($query)
    {
        return $query->where('status', 'sedang_disewa');
    }

    /**
     * Scope untuk penyewaan yang sudah dikembalikan
     */
    public function scopeSudahDikembalikan($query)
    {
        return $query->where('status', 'sudah_dikembalikan');
    }
}
