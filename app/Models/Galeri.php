<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Galeri extends Model
{
    protected $table = 'galeri';

    protected $fillable = [
        'kegiatan_id',
        'episode_id',
        'caption',
        'kategori',
        'path_foto',
        'urutan',
        'is_featured',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
    ];

    // ── Relasi ────────────────────────────────────────────────────────────────

    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class, 'kegiatan_id');
    }

    public function episode(): BelongsTo
    {
        return $this->belongsTo(Episode::class, 'episode_id');
    }

    // ── Scopes ────────────────────────────────────────────────────────────────

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('urutan')->orderBy('created_at', 'desc');
    }

    // ── Accessors ─────────────────────────────────────────────────────────────

    public function getFotoUrlAttribute(): string
    {
        return asset('storage/' . $this->path_foto);
    }
}
