@extends('layouts.app')

@section('title', $kegiatan->judul . ' - ')
@section('meta_description', Str::limit(strip_tags($kegiatan->deskripsi), 160))

@php
    $statusMap = [
        'berlangsung' => ['label' => 'Sedang Berlangsung', 'bg' => 'bg-blue-100 text-blue-700 border-blue-200'],
        'akan_datang' => ['label' => 'Akan Datang', 'bg' => 'bg-amber-100 text-amber-700 border-amber-200'],
        'selesai'     => ['label' => 'Selesai', 'bg' => 'bg-emerald-100 text-emerald-700 border-emerald-200'],
    ];
    $statusInfo = $statusMap[$kegiatan->status] ?? ['label' => '-', 'bg' => 'bg-slate-100 text-slate-600 border-slate-200'];
@endphp

@section('content')

{{-- ── Hero / Cover ──────────────────────────────────────────────────────── --}}
<div class="w-full bg-gradasi-dark relative overflow-hidden">
    @if($kegiatan->thumbnail)
        <img src="{{ asset('storage/' . $kegiatan->thumbnail) }}"
             alt="{{ $kegiatan->judul }}"
             class="absolute inset-0 w-full h-full object-cover opacity-25">
    @endif
    <div class="relative max-w-5xl mx-auto px-6 md:px-12 pt-32 pb-16 z-10">
        <a href="{{ route('home') }}#kegiatan"
           class="inline-flex items-center gap-2 text-white/60 hover:text-white text-sm font-semibold mb-8 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Beranda
        </a>

        <div class="flex flex-wrap gap-2 mb-5">
            <span class="px-3 py-1 rounded-full bg-white/10 text-white text-xs font-bold uppercase tracking-widest border border-white/20">
                @if($kegiatan->episode)
                    {{ $kegiatan->episode->nama }} — {{ $kegiatan->episode->judul }}
                @else
                    Kegiatan
                @endif
            </span>
            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-widest border {{ $statusInfo['bg'] }}">
                {{ $statusInfo['label'] }}
            </span>
        </div>

        <h1 class="text-3xl md:text-5xl font-extrabold text-white leading-tight max-w-3xl mb-6">
            {{ $kegiatan->judul }}
        </h1>

        <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-white/60 text-sm">
            @if($kegiatan->tanggal_mulai)
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    {{ $kegiatan->tanggal_mulai->translatedFormat('d F Y') }}
                    @if($kegiatan->tanggal_selesai)
                        — {{ $kegiatan->tanggal_selesai->translatedFormat('d F Y') }}
                    @endif
                </span>
            @endif
            @if($kegiatan->lokasi)
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    {{ $kegiatan->lokasi }}
                </span>
            @endif
        </div>
    </div>
</div>

{{-- ── Body ─────────────────────────────────────────────────────────────── --}}
<div class="bg-slate-50 py-12">
    <div class="max-w-5xl mx-auto px-6 md:px-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

            {{-- Konten Utama --}}
            <main class="lg:col-span-2 space-y-10">

                {{-- Artikel --}}
                <article class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 md:p-10">
                    <h2 class="text-xl font-bold text-gradasi-dark mb-6 pb-4 border-b border-slate-100">Tentang Kegiatan</h2>
                    @if($kegiatan->deskripsi)
                        <div class="prose prose-slate prose-base md:prose-lg max-w-none leading-relaxed text-slate-700 space-y-4">
                            {!! nl2br(e($kegiatan->deskripsi)) !!}
                        </div>
                    @else
                        <p class="text-slate-400 italic">Deskripsi kegiatan belum tersedia.</p>
                    @endif
                </article>

                {{-- Galeri Dokumentasi --}}
                @if($kegiatan->galeris->count() > 0)
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 md:p-10">
                        <h2 class="text-xl font-bold text-gradasi-dark mb-6 pb-4 border-b border-slate-100">
                            Galeri Dokumentasi
                            <span class="ml-2 text-sm font-normal text-slate-400">({{ $kegiatan->galeris->count() }} foto)</span>
                        </h2>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3 md:gap-4">
                            @foreach($kegiatan->galeris as $foto)
                                <div class="relative rounded-xl overflow-hidden group cursor-pointer aspect-video bg-slate-100"
                                     x-data
                                     @click="$dispatch('open-lightbox', '{{ asset('storage/' . $foto->path_foto) }}')">
                                    <img src="{{ asset('storage/' . $foto->path_foto) }}"
                                         alt="{{ $foto->caption }}"
                                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                         loading="lazy">
                                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                        <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                        </svg>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

            </main>

            {{-- Sidebar --}}
            <aside class="lg:col-span-1 space-y-6">

                {{-- Statistik Partisipasi --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 sticky top-24">
                    <h3 class="text-sm font-bold text-slate-500 uppercase tracking-widest mb-5">Statistik Partisipasi</h3>
                    <div class="space-y-4">
                        @if($kegiatan->jumlah_pt)
                            <div class="flex items-center justify-between py-3 border-b border-slate-50">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-lg bg-gradasi-primary/10 flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5 text-gradasi-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                    </div>
                                    <span class="text-sm text-slate-600 font-medium">Perguruan Tinggi</span>
                                </div>
                                <span class="text-xl font-extrabold text-gradasi-dark">{{ $kegiatan->jumlah_pt }}</span>
                            </div>
                        @endif
                        @if($kegiatan->jumlah_mahasiswa)
                            <div class="flex items-center justify-between py-3 border-b border-slate-50">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-lg bg-blue-50 flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    </div>
                                    <span class="text-sm text-slate-600 font-medium">Mahasiswa</span>
                                </div>
                                <span class="text-xl font-extrabold text-gradasi-dark">{{ number_format($kegiatan->jumlah_mahasiswa, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        @if($kegiatan->jumlah_dpl)
                            <div class="flex items-center justify-between py-3 border-b border-slate-50">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-lg bg-teal-50 flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5 text-teal-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    </div>
                                    <span class="text-sm text-slate-600 font-medium">Dosen Pembimbing</span>
                                </div>
                                <span class="text-xl font-extrabold text-gradasi-dark">{{ $kegiatan->jumlah_dpl }}</span>
                            </div>
                        @endif
                        @if($kegiatan->jumlah_desa)
                            <div class="flex items-center justify-between py-3 border-b border-slate-50">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-lg bg-emerald-50 flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                    </div>
                                    <span class="text-sm text-slate-600 font-medium">Desa</span>
                                </div>
                                <span class="text-xl font-extrabold text-gradasi-dark">{{ $kegiatan->jumlah_desa }}</span>
                            </div>
                        @endif
                        @if($kegiatan->jumlah_kecamatan)
                            <div class="flex items-center justify-between py-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-lg bg-violet-50 flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5 text-violet-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                                    </div>
                                    <span class="text-sm text-slate-600 font-medium">Kecamatan</span>
                                </div>
                                <span class="text-xl font-extrabold text-gradasi-dark">{{ $kegiatan->jumlah_kecamatan }}</span>
                            </div>
                        @endif
                    </div>
                </div>

            </aside>
        </div>
    </div>
</div>

{{-- Lightbox Modal --}}
<div x-data="{ isOpen: false, imageUrl: '' }"
     @open-lightbox.window="isOpen = true; imageUrl = $event.detail"
     @keydown.escape.window="isOpen = false"
     x-show="isOpen"
     class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/95 backdrop-blur-sm"
     style="display: none;">
    <button @click="isOpen = false" class="absolute top-6 right-6 text-white/50 hover:text-white transition-colors">
        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
    <img :src="imageUrl" @click.away="isOpen = false"
         class="max-w-full max-h-[90vh] object-contain rounded-lg shadow-2xl"
         x-transition.scale.origin.center>
</div>

@endsection

