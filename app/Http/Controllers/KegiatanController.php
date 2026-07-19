<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    public function show($id)
    {
        $kegiatan = Kegiatan::with('galeris')->findOrFail($id);
        
        return view('pages.kegiatan-detail', compact('kegiatan'));
    }
}
