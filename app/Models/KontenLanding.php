<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KontenLanding extends Model
{
    protected $table = 'konten_landing';

    protected $fillable = [
        'kunci',
        'label',
        'nilai',
        'tipe',
        'grup',
    ];

    /**
     * Helper cepat untuk mengambil nilai konten berdasarkan kunci.
     */
    public static function getVal(string $kunci, string $default = '')
    {
        $konten = self::where('kunci', $kunci)->first();
        return $konten ? $konten->nilai : $default;
    }

    /**
     * Helper to get proper image URL.
     */
    public function getImageUrlAttribute()
    {
        if (empty($this->nilai)) return '';
        if (\Illuminate\Support\Str::startsWith($this->nilai, ['http://', 'https://'])) return $this->nilai;
        if (\Illuminate\Support\Str::startsWith($this->nilai, ['build/', 'images/'])) return asset($this->nilai);
        return asset('storage/' . $this->nilai);
    }
}
