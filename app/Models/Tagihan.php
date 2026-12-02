<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tagihan extends Model
{
    protected $table = 'tagihans';

    protected $fillable = ['sewa_id', 'periode', 'jumlah', 'jatuh_tempo', 'status'];

    protected $casts = [
        'periode'     => 'date',
        'jatuh_tempo' => 'date',
    ];

    public const STATUS = ['belum', 'menunggu', 'lunas'];

    public function sewa(): BelongsTo
    {
        return $this->belongsTo(Sewa::class);
    }

    public function pembayarans(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function terlambat(): bool
    {
        return $this->status !== 'lunas' && $this->jatuh_tempo->lt(today());
    }
}