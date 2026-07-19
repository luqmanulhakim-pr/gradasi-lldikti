<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Episode extends Model
{
    protected $fillable = [
        'nama', 'judul', 'deskripsi', 'penjelasan', 'link', 'logo_path', 'background_image', 'warna', 'urutan', 'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function kegiatans()
    {
        return $this->hasMany(Kegiatan::class);
    }
}
