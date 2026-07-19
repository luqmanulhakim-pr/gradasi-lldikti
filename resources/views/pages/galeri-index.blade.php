@extends('layouts.app')

@section('title', 'Galeri Kegiatan - ')

@section('content')
<div class="pt-24 pb-12 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-6 md:px-12">
        
        <!-- Header -->
        <div class="text-center max-w-3xl mx-auto mb-12">
            <h1 class="text-3xl md:text-5xl font-bold text-gradasi-dark mb-4">Galeri Kegiatan</h1>
            <p class="text-slate-600 md:text-lg">Kumpulan dokumentasi aksi nyata kolaborasi Pentahelix di seluruh Jawa Barat dan Banten.</p>
        </div>

        <!-- Filter / Tabs -->
        @php
            $currentKategori = request()->query('kategori', 'semua');
            $tabs = [
                'semua' => 'Semua',
                'KKN' => 'KKN Tematik',
                'Workshop' => 'Workshop',
                'Pameran' => 'Pameran & Riset',
                'Edukasi' => 'Edukasi Masyarakat',
                'Apresiasi' => 'Apresiasi & Penghargaan',
                'Lainnya' => 'Lainnya',
            ];
        @endphp
        
        <div class="flex flex-wrap justify-center gap-2 mb-10">
            @foreach($tabs as $key => $label)
                <a href="{{ route('galeri.index', ['kategori' => $key]) }}" 
                   class="px-5 py-2 rounded-full text-sm font-semibold transition-all duration-300 {{ $currentKategori === $key ? 'bg-gradasi-primary text-white shadow-md' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <!-- Grid -->
        @if($galeriList->isEmpty())
            <div class="text-center py-20 bg-white rounded-3xl shadow-sm border border-slate-100">
                <svg class="w-16 h-16 mx-auto mb-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <h3 class="text-lg font-bold text-slate-700 mb-1">Belum Ada Foto</h3>
                <p class="text-slate-500">Tidak ada dokumentasi untuk kategori ini.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($galeriList as $foto)
                    @php
                        $categoryColors = [
                            'KKN'       => ['label' => 'text-gradasi-red',       'cat' => 'KKN Tematik'],
                            'Workshop'  => ['label' => 'text-gradasi-teal',      'cat' => 'Workshop'],
                            'Pameran'   => ['label' => 'text-gradasi-purple',    'cat' => 'Pameran & Riset'],
                            'Edukasi'   => ['label' => 'text-gradasi-secondary', 'cat' => 'Edukasi'],
                            'Apresiasi' => ['label' => 'text-gradasi-teal',      'cat' => 'Apresiasi'],
                            'Lainnya'   => ['label' => 'text-gradasi-primary',   'cat' => 'Lainnya'],
                        ];
                        $catColor = $categoryColors[$foto->kategori] ?? ['label' => 'text-gradasi-primary', 'cat' => $foto->kategori ?? ''];
                    @endphp

                    <div class="relative rounded-2xl overflow-hidden group shadow-sm bg-white cursor-pointer aspect-[4/3]" x-data @click="$dispatch('open-lightbox', '{{ asset('storage/' . $foto->path_foto) }}')">
                        <img src="{{ asset('storage/' . $foto->path_foto) }}"
                             alt="{{ $foto->caption }}"
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                             loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-5">
                            @if($foto->kategori)
                                <span class="text-[10px] font-bold {{ $catColor['label'] }} uppercase tracking-widest mb-1">{{ $catColor['cat'] }}</span>
                            @endif
                            <h3 class="text-white font-bold text-sm leading-snug">{{ $foto->caption }}</h3>
                            @if($foto->kegiatan)
                                <p class="text-white/70 text-xs mt-1 truncate">{{ $foto->kegiatan->judul }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($galeriList->hasPages())
                <div class="mt-12">
                    {{ $galeriList->links() }}
                </div>
            @endif
        @endif
        
    </div>
</div>

<!-- Lightbox Modal -->
<div x-data="{ isOpen: false, imageUrl: '' }" 
     @open-lightbox.window="isOpen = true; imageUrl = $event.detail" 
     @keydown.escape.window="isOpen = false"
     x-show="isOpen" 
     class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/95 backdrop-blur-sm" 
     style="display: none;">
     
    <button @click="isOpen = false" class="absolute top-6 right-6 text-white/50 hover:text-white transition-colors">
        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
    </button>
    
    <img :src="imageUrl" @click.away="isOpen = false" class="max-w-full max-h-[90vh] object-contain rounded-lg shadow-2xl" x-transition.scale.origin.center>
</div>
@endsection
