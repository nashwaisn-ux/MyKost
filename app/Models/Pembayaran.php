<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayarans';

    protected $fillable = ['tagihan_id', 'bukti_transfer', 'tanggal_bayar', 'status', 'catatan'];

    protected $casts = ['tanggal_bayar' => 'date'];

    public function tagihan(): BelongsTo
    {
        return $this->belongsTo(Tagihan::class);
    }
}