<section id="beranda" class="relative min-h-screen flex items-center overflow-hidden">
    <!-- Background Image -->
    <div class="absolute inset-0 z-0 bg-slate-900">
        <img src="{{ $konten->get('hero_background')?->image_url ?: '' }}" 
             alt="Background" 
             class="absolute top-0 left-0 w-full h-full object-cover opacity-30">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/60 to-transparent"></div>
    </div>

    <div class="max-w-7xl mx-auto px-6 md:px-12 relative z-10 pt-20">
        <div class="text-center max-w-4xl mx-auto">
            <span class="inline-block py-1 px-4 rounded-full bg-white/10 text-white text-xs font-bold mb-5 tracking-widest uppercase border border-white/20 backdrop-blur-sm">
                LLDIKTI Wilayah IV
            </span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-4 leading-snug drop-shadow-md">
                G R A <span class="text-gradasi-primary">D A S I</span>
            </h1>
            <h2 class="text-xl md:text-2xl text-slate-200 mb-6 font-normal drop-shadow">
                {{ $konten->get('hero_subtitle')?->nilai ?: 'Gotong Royong Akademisi Bersinergi dan Berinovasi' }}
            </h2>
            <p class="text-base md:text-lg text-slate-300 mb-8 max-w-2xl mx-auto leading-relaxed">
                {{ $konten->get('hero_deskripsi')?->nilai ?: 'Mendukung gerakan "Diktisaintek Berdampak", memastikan kegiatan pendidikan tinggi sains dan teknologi tidak hanya berhenti sebagai output akademik, melainkan menjadi outcome yang dirasakan langsung oleh masyarakat.' }}
            </p>
            
            <!-- Supporting Logos -->
            <div class="flex flex-col items-center justify-center mt-12 pt-8 border-t border-white/10 max-w-lg mx-auto">
                <span class="text-xs text-slate-400 uppercase tracking-widest font-semibold mb-6">Didukung Penuh Oleh</span>
                <div class="flex items-center justify-center gap-6 md:gap-10">
                    <img src="{{ asset('images/lldikti4.png') }}" alt="LLDIKTI Wilayah 4" class="h-auto w-auto max-h-12 sm:max-h-16 max-w-[150px] sm:max-w-[200px] object-contain drop-shadow-md opacity-90 hover:opacity-100 transition-opacity">
                    <img src="{{ asset('images/diktisaintek.png') }}" alt="Diktisaintek Berdampak" class="h-auto w-auto max-h-12 sm:max-h-16 max-w-[150px] sm:max-w-[200px] object-contain drop-shadow-md opacity-90 hover:opacity-100 transition-opacity">
                </div>
            </div>
        </div>
    </div>
</section>
