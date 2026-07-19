<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->query('kategori', 'semua');

        $query = Galeri::latest();

        if ($kategori !== 'semua') {
            $query->where('kategori', $kategori);
        }

        $galeriList = $query->paginate(12)->withQueryString();

        return view('pages.galeri-index', compact('galeriList'));
    }
}
