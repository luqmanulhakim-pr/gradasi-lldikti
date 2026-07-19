<section id="galeri" class="py-20 bg-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 md:px-12 relative z-10">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-block py-1.5 px-4 rounded-full bg-slate-100 text-slate-600 text-xs font-bold mb-6 tracking-widest uppercase">
                Momen Berdampak
            </span>
            <h2 class="text-3xl md:text-4xl font-bold text-gradasi-dark mb-4 leading-snug">Galeri Kegiatan</h2>
            <p class="text-base md:text-lg text-slate-600 leading-relaxed">Dokumentasi dampak nyata orkestrasi Pentahelix dalam menyelesaikan isu strategis daerah di Jawa Barat dan Banten.</p>
        </div>

        @if($galeriList->isEmpty())
            <div class="text-center py-16 text-slate-400">
                <svg class="w-16 h-16 mx-auto mb-4 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <p>Belum ada foto galeri yang diunggah.</p>
                <p class="text-sm mt-1">Upload foto melalui panel admin.</p>
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                @foreach($galeriList as $index => $foto)
                    @php
                        $categoryColors = [
                            'KKN'       => ['label' => 'text-gradasi-red',       'cat' => 'KKN Tematik'],
                            'Workshop'  => ['label' => 'text-gradasi-teal',      'cat' => 'Workshop'],
                            'Pameran'   => ['label' => 'text-gradasi-purple',    'cat' => 'Pameran & Riset'],
                            'Edukasi'   => ['label' => 'text-gradasi-secondary', 'cat' => 'Edukasi'],
                            'Apresiasi' => ['label' => 'text-gradasi-teal',      'cat' => 'Apresiasi'],
                            'Lainnya'   => ['label' => 'text-gradasi-primary',   'cat' => 'Lainnya'],
                        ];
                        $catColor = $categoryColors[$foto->kategori] ?: ['label' => 'text-gradasi-primary', 'cat' => $foto->kategori ?: ''];
                    @endphp

                    <div class="relative rounded-2xl overflow-hidden group shadow-sm bg-slate-100 aspect-[4/3]">
                        <img src="{{ asset('storage/' . $foto->path_foto) }}"
                             alt="{{ $foto->caption }}"
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                             loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-4 md:p-6">
                            @if($foto->kategori)
                                <span class="text-xs font-bold {{ $catColor['label'] }} uppercase tracking-widest mb-1">{{ $catColor['cat'] }}</span>
                            @endif
                            <h3 class="text-white font-bold text-sm leading-tight">{{ $foto->caption }}</h3>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="mt-12 text-center">
            <a href="{{ route('galeri.index') }}" class="inline-flex items-center gap-2 px-8 py-3 rounded-full bg-gradasi-primary text-white font-bold hover:bg-gradasi-dark transition-all duration-300 shadow-md hover:shadow-lg">
                <span>Lihat Semua Galeri</span>
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
            </a>
        </div>

    </div>
</section>
