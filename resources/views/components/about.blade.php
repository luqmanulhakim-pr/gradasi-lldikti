<section id="tentang" class="py-24 bg-sky-50/50 relative overflow-hidden border-t border-sky-100">

    <!-- Dekorasi background -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-gradasi-primary/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-sky-400/10 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2"></div>
    
    <div class="max-w-7xl mx-auto px-6 md:px-12 relative z-10">
        
        <!-- Header & Text (Centered) -->
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-block py-1.5 px-4 rounded-full bg-white text-gradasi-primary shadow-sm text-xs font-bold mb-6 tracking-widest uppercase border border-sky-100">
                Kolaborasi Pentahelix
            </span>
            <h2 class="text-2xl md:text-4xl font-bold text-slate-900 mb-6 leading-snug">{{ $konten['tentang_judul']?->nilai ?: 'Membangun Ekosistem Inovasi Perguruan Tinggi' }}</h2>
            <div class="w-20 h-1.5 bg-gradasi-secondary rounded-full mb-8"></div>
            
            <div class="prose prose-slate prose-lg max-w-none mb-10">
                <p class="text-slate-600 leading-relaxed mb-6">
                {{ $konten['tentang_paragraf_1']?->nilai ?: 'GRADASI melibatkan kolaborasi erat Pentahelix antara Perguruan Tinggi, LLDIKTI, Pemerintah Daerah, DUDI (Dunia Usaha Dunia Industri), dan Masyarakat.' }}
                </p>
                <p class="text-slate-600 leading-relaxed">
                {{ $konten['tentang_paragraf_2']?->nilai ?: 'Sebagai daya pendorong program ini, ekosistem LLDIKTI Wilayah IV (Jawa Barat & Banten) bergerak bersama untuk mewujudkan inovasi nyata yang dirasakan masyarakat.' }}
                </p>
            </div>
        </div>

        <!-- Middle Graphic & Floating Stats -->
        <div class="relative flex justify-center items-center mb-24 min-h-[480px] py-10">
            
            <!-- Center Image -->
            <div class="absolute inset-0 z-10 flex justify-center items-center pointer-events-none">
                <img src="{{ $konten['tentang_gambar']?->image_url ?: asset('images/elemen-gradasi.png') }}" 
                     alt="Elemen Pentahelix Gradasi" 
                     class="w-[460px] md:w-[600px] h-auto drop-shadow-2xl opacity-95">
            </div>

            <!-- TOP LEFT: Jumlah PT -->
            <div class="absolute top-0 left-0 z-20 bg-white rounded-2xl shadow-xl border border-slate-100 px-6 py-4 text-left w-40 md:w-48">
                <div class="text-3xl md:text-4xl font-extrabold text-gradasi-primary leading-none counter-value" 
                     data-target="{{ preg_replace('/[^0-9]/', '', $konten['stat_jumlah_pt']?->nilai ?? '420') }}"
                     data-suffix="{{ preg_replace('/[0-9.,]/', '', $konten['stat_jumlah_pt']?->nilai ?? '') }}">
                    {{ $konten['stat_jumlah_pt']?->nilai ?: '420' }}
                </div>
                <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500 mt-1">Perguruan Tinggi</div>
            </div>

            <!-- TOP RIGHT: Jumlah Dosen -->
            <div class="absolute top-0 right-0 z-20 bg-white rounded-2xl shadow-xl border border-slate-100 px-6 py-4 text-left w-40 md:w-48">
                <div class="text-3xl md:text-4xl font-extrabold text-gradasi-secondary leading-none counter-value"
                     data-target="{{ preg_replace('/[^0-9]/', '', $konten['stat_jumlah_dosen']?->nilai ?? '31169') }}"
                     data-suffix="{{ preg_replace('/[0-9.,]/', '', $konten['stat_jumlah_dosen']?->nilai ?? '') }}">
                    {{ $konten['stat_jumlah_dosen']?->nilai ?: '31.169' }}
                </div>
                <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500 mt-1">Dosen Aktif</div>
            </div>

            <!-- BOTTOM LEFT: Jumlah Mahasiswa -->
            <div class="absolute bottom-0 left-0 z-20 bg-white rounded-2xl shadow-xl border border-slate-100 px-6 py-4 text-left w-40 md:w-48">
                <div class="text-3xl md:text-4xl font-extrabold text-sky-500 leading-none counter-value-text">
                    {{ $konten['stat_jumlah_mahasiswa']?->nilai ?: '756K+' }}
                </div>
                <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500 mt-1">Mahasiswa</div>
            </div>

            <!-- BOTTOM RIGHT: Program Studi -->
            <div class="absolute bottom-0 right-0 z-20 bg-white rounded-2xl shadow-xl border border-slate-100 px-6 py-4 text-left w-40 md:w-48">
                <div class="text-3xl md:text-4xl font-extrabold text-blue-800 leading-none counter-value" 
                     data-target="1713"
                     data-suffix="">
                    1.713
                </div>
                <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500 mt-1">Program Studi</div>
            </div>
        </div>

        <!-- 3 Portal Cards -->
        <div id="program" class="pt-4">
            <h3 class="text-xl md:text-2xl font-bold text-slate-700 mb-8 text-center md:text-left">Program Inisiatif Unggulan</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8 max-w-6xl mx-auto">
                @foreach($episodes as $episode)
                    <div class="group relative bg-white p-8 rounded-3xl shadow-md hover:shadow-xl transition-all duration-500 border border-slate-100 hover:border-[{{ $episode->warna }}]/30 flex flex-col items-start hover:-translate-y-2">
                        <div class="w-16 h-16 rounded-2xl bg-slate-50 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:rotate-3 transition-transform duration-500">
                            @if($episode->logo_path)
                                <img src="{{ asset('storage/' . $episode->logo_path) }}" alt="{{ $episode->nama }}" class="w-10 h-10 object-contain">
                            @else
                                <svg class="w-8 h-8 text-{{ $episode->warna }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            @endif
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-widest mb-1" style="color: {{ $episode->warna }}">{{ $episode->nama }}</span>
                        <h3 class="text-xl font-bold text-slate-800 mb-3 group-hover:opacity-80 transition-opacity" style="color: {{ $episode->warna }}">{{ $episode->judul }}</h3>
                        <p class="text-slate-600 text-sm leading-relaxed mb-6 flex-grow">
                            {{ $episode->deskripsi }}
                        </p>
                        @if($episode->link)
                        <a href="{{ $episode->link }}" target="_blank" class="mt-auto inline-flex items-center text-sm font-bold group/link" style="color: {{ $episode->warna }}">
                            Buka Portal
                            <svg class="w-4 h-4 ml-1 transform group-hover/link:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                        </a>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Counting Animation Script -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const counters = document.querySelectorAll('.counter-value');
        
        const formatNumber = (num) => {
            return new Intl.NumberFormat('id-ID').format(num);
        };

        const animateCounter = (counter) => {
            const target = +counter.getAttribute('data-target');
            const suffix = counter.getAttribute('data-suffix') || '';
            const duration = 2000;
            const frameDuration = 1000 / 60;
            const totalFrames = Math.round(duration / frameDuration);
            let frame = 0;
            
            const easeOutQuad = t => t * (2 - t);
            
            const countInterval = setInterval(() => {
                frame++;
                const progress = easeOutQuad(frame / totalFrames);
                const currentCount = Math.round(target * progress);
                
                counter.innerText = formatNumber(currentCount) + suffix;
                
                if (frame === totalFrames) {
                    clearInterval(countInterval);
                    counter.innerText = formatNumber(target) + suffix;
                }
            }, frameDuration);
        };

        const observerOptions = {
            threshold: 0.5
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counter = entry.target;
                    if (!counter.classList.contains('animated')) {
                        counter.classList.add('animated');
                        animateCounter(counter);
                    }
                }
            });
        }, observerOptions);

        counters.forEach(counter => {
            observer.observe(counter);
        });
    });
</script>

