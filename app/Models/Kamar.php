<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Kamar extends Model
{
    protected $fillable = ['nomor', 'tipe', 'harga', 'fasilitas', 'foto', 'status'];

    public const STATUS = ['kosong', 'terisi', 'perbaikan'];

    // $kamar->foto_url
    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? Storage::disk('public')->url($this->foto) : null;
    }
}