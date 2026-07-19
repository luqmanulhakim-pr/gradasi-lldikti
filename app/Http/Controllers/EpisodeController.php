<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Episode;

class EpisodeController extends Controller
{
    public function show($id)
    {
        $episode = Episode::active()->findOrFail($id);
        
        return view('pages.episode-show', compact('episode'));
    }
}
