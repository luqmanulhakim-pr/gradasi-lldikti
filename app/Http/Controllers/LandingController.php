<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use App\Models\Kegiatan;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->query('kategori', 'semua');

        $query = Kegiatan::active()->ordered();

        if ($kategori === 'berlangsung') {
            $query->berlangsung();
        } elseif ($kategori === 'akan_datang') {
            $query->akanDatang();
        } elseif ($kategori === 'selesai') {
            $query->selesai();
        }

        $kegiatanList = $query->paginate(10)->withQueryString()->fragment('kegiatan');

        $galeriList = Galeri::latest()
            ->limit(8)
            ->get();
            
        $konten = \App\Models\KontenLanding::all()->keyBy('kunci');

        $episodes = \App\Models\Episode::active()->orderBy('urutan')->get();

        return view('pages.landing', compact('kegiatanList', 'galeriList', 'konten', 'episodes'));
    }
}
