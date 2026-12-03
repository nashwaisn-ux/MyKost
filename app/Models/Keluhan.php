<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Keluhan extends Model
{
    protected $table = 'keluhans';

    protected $fillable = ['user_id', 'kamar_id', 'judul', 'deskripsi', 'foto', 'status', 'tanggapan'];

    public const STATUS = ['baru', 'diproses', 'selesai'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class);
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? Storage::disk('public')->url($this->foto) : null;
    }
}