<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Kegiatan extends Model
{
    protected $table = 'kegiatan';

    protected $fillable = [
        'judul',
        'episode_id',
        'deskripsi',
        'lokasi',
        'jumlah_pt',
        'jumlah_dpl',
        'jumlah_mahasiswa',
        'jumlah_kecamatan',
        'jumlah_desa',
        'tanggal_mulai',
        'tanggal_selesai',
        'thumbnail',
        'is_active',
    ];

    /**
     * Cast attributes to native types
     */
    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'is_active' => 'boolean',
    ];

    public function episode(): BelongsTo
    {
        return $this->belongsTo(Episode::class);
    }

    /**
     * Relasi ke Galeri
     */
    public function galeris(): HasMany
    {
        return $this->hasMany(Galeri::class);
    }

    /**
     * Scope untuk mengambil hanya kegiatan yang aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope untuk kegiatan yang sedang berlangsung
     */
    public function scopeBerlangsung($query)
    {
        return $query->where('tanggal_mulai', '<=', now())
                     ->where(function($q) {
                         $q->whereNull('tanggal_selesai')
                           ->orWhere('tanggal_selesai', '>=', now());
                     });
    }

    /**
     * Scope untuk kegiatan yang akan datang
     */
    public function scopeAkanDatang($query)
    {
        return $query->where('tanggal_mulai', '>', now());
    }

    /**
     * Scope untuk kegiatan yang sudah selesai
     */
    public function scopeSelesai($query)
    {
        return $query->whereNotNull('tanggal_selesai')
                     ->where('tanggal_selesai', '<', now());
    }

    /**
     * Scope untuk mengurutkan berdasarkan yang terbaru (created_at)
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    /**
     * Accessor untuk mengecek status kegiatan
     */
    public function getStatusAttribute(): string
    {
        $now = now();
        
        if ($this->tanggal_mulai > $now) {
            return 'Akan Datang';
        }
        
        if ($this->tanggal_selesai && $this->tanggal_selesai < $now) {
            return 'Selesai';
        }
        
        return 'Berlangsung';
    }

    /**
     * Accessor untuk warna status
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'Berlangsung' => 'success',
            'Akan Datang' => 'warning',
            'Selesai'     => 'gray',
            default       => 'primary',
        };
    }

    /**
     * Accessor untuk durasi kegiatan dalam hari
     */
    public function getDurasiHariAttribute(): ?int
    {
        if (!$this->tanggal_selesai) {
            return null;
        }
        
        return $this->tanggal_mulai->diffInDays($this->tanggal_selesai) + 1;
    }

    /**
     * Helper untuk menampilkan thumbnail (kembalikan placeholder jika kosong)
     */
    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail) {
            return asset('storage/' . $this->thumbnail);
        }
        
        // Fallback placeholder per episode
        $episodeNum = $this->episode ? $this->episode->nama : 'Umum';
        return 'https://placehold.co/600x400/1B3A6B/white?text=' . urlencode($episodeNum);
    }

    // ── Boot ─────────────────────────────────────────────────────────────────

    protected static function boot(): void
    {
        parent::boot();
    }
}
