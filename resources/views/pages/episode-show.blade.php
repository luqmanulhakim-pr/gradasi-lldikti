@extends('layouts.app')

@section('title', $episode->judul . ' - ')
@section('meta_description', Str::limit(strip_tags($episode->deskripsi), 160))

@section('content')

{{-- ── Hero / Cover ──────────────────────────────────────────────────────── --}}
<div class="w-full relative overflow-hidden" style="background-color: {{ $episode->background_image ? '#0f172a' : ($episode->warna === 'gradasi-primary' ? '#1B3A6B' : $episode->warna) }};">
    @if($episode->background_image)
        <img src="{{ asset('storage/' . $episode->background_image) }}"
             alt="{{ $episode->judul }}"
             class="absolute inset-0 w-full h-full object-cover opacity-40 z-0">
        <!-- Subtle gradient of the episode's color -->
        <div class="absolute inset-0 w-full h-full opacity-40 z-0 mix-blend-multiply" style="background: linear-gradient(to right, {{ $episode->warna === 'gradasi-primary' ? '#1B3A6B' : $episode->warna }}, transparent);"></div>
    @else
        <div class="absolute inset-0 w-full h-full bg-slate-900/30 z-0"></div>
    @endif
    <div class="relative max-w-5xl mx-auto px-6 md:px-12 pt-32 pb-16 z-10">
        
        <a href="{{ route('home') }}#program"
           class="inline-flex items-center gap-2 text-white/60 hover:text-white text-sm font-semibold mb-8 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Beranda
        </a>

        <div class="flex flex-wrap gap-2 mb-5">
            <span class="px-3 py-1 rounded-full bg-white/10 text-white text-xs font-bold uppercase tracking-widest border border-white/20">
                {{ $episode->nama }}
            </span>
        </div>

        <h1 class="text-3xl md:text-5xl font-extrabold text-white leading-tight max-w-3xl mb-6">
            {{ $episode->judul }}
        </h1>
        
        <p class="text-white/80 text-base md:text-lg max-w-2xl leading-relaxed">
            {{ $episode->deskripsi }}
        </p>
    </div>
</div>

{{-- ── Main Content ──────────────────────────────────────────────────────── --}}
<div class="bg-white py-12 md:py-20 relative z-20">
    <div class="max-w-4xl mx-auto px-6 md:px-12">
        
        <div class="prose prose-lg prose-slate max-w-none 
                    prose-headings:font-bold prose-headings:text-slate-800 
                    prose-a:text-gradasi-secondary hover:prose-a:text-gradasi-primary prose-a:transition-colors
                    prose-img:rounded-2xl prose-img:shadow-md
                    mb-16">
            @if($episode->penjelasan)
                {!! $episode->penjelasan !!}
            @else
                <div class="text-center py-16 bg-slate-50 rounded-3xl border border-slate-100">
                    <svg class="w-16 h-16 text-slate-300 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5L18.5 7H20" />
                    </svg>
                    <h3 class="text-xl font-bold text-slate-400">Belum Ada Penjelasan Detail</h3>
                    <p class="text-slate-500 mt-2">Detail untuk episode ini akan segera diperbarui.</p>
                </div>
            @endif
        </div>

        @if($episode->link)
            <div class="mt-12 text-center border-t border-slate-100 pt-12">
                <h3 class="text-2xl font-bold text-slate-800 mb-4">Mulai Eksplorasi Sekarang</h3>
                <p class="text-slate-600 mb-8 max-w-xl mx-auto">Kunjungi portal resmi aplikasi untuk memulai langkah aksi nyata kolaborasi Pentahelix ini.</p>
                
                <a href="{{ $episode->link }}" target="_blank" 
                   class="inline-flex items-center gap-3 px-8 py-4 rounded-xl text-white font-bold text-lg hover:shadow-xl transition-all hover:-translate-y-1"
                   style="background-color: {{ $episode->warna === 'gradasi-primary' ? '#1B3A6B' : $episode->warna }};">
                    Masuk Aplikasi &rarr;
                </a>
            </div>
        @endif
        
    </div>
</div>

@endsection
