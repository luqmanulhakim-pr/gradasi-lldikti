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
            <h2 class="text-2xl md:text-4xl font-bold text-slate-900 mb-6 leading-snug">{{ $konten->get('tentang_judul')?->nilai ?? 'Membangun Ekosistem Inovasi Perguruan Tinggi' }}</h2>
            
            <div class="prose prose-slate prose-lg max-w-none mb-10">
                <p class="text-slate-600 leading-relaxed mb-6">
                {{ $konten->get('tentang_paragraf_1')?->nilai ?? 'GRADASI melibatkan kolaborasi erat Pentahelix antara Perguruan Tinggi, LLDIKTI, Pemerintah Daerah, DUDI (Dunia Usaha Dunia Industri), dan Masyarakat.' }}
                </p>
                <p class="text-slate-600 leading-relaxed">
                {{ $konten->get('tentang_paragraf_2')?->nilai ?? 'Sebagai daya pendorong program ini, ekosistem LLDIKTI Wilayah IV (Jawa Barat & Banten) bergerak bersama untuk mewujudkan inovasi nyata yang dirasakan masyarakat.' }}
                </p>
            </div>
        </div>

        <!-- Middle Graphic & Floating Stats -->
        <div class="flex justify-center items-center mb-16 md:mb-24 py-10 w-full px-4">
            
            <!-- Image & Stats Wrapper -->
            <div class="relative z-10 inline-block">
                
                <img src="{{ $konten->get('tentang_gambar')?->image_url ?: asset('images/elemen-gradasi.png') }}" 
                     alt="Elemen Pentahelix Gradasi" 
                     class="w-[350px] md:w-[600px] lg:w-[700px] h-auto drop-shadow-2xl opacity-95 pointer-events-none">

                <!-- Floating Stat 1: PT (Top Left) -->
                <div class="absolute -top-4 md:-top-8 -left-4 md:-left-[15%] z-20 bg-white shadow-xl rounded-xl md:rounded-2xl p-4 md:p-6 flex flex-col items-center justify-center transform -rotate-3 hover:rotate-0 transition-transform duration-300 border border-slate-100 min-w-[130px] md:min-w-[200px]">
                    <div class="text-3xl md:text-5xl font-black text-sky-800 mb-1">
                        <span class="counter-value" data-target="{{ (int)str_replace('.', '', $konten->get('stat_jumlah_pt')?->nilai ?: '420') }}">0</span>
                    </div>
                    <div class="text-[10px] md:text-xs font-bold text-slate-500 uppercase tracking-widest text-center">Perguruan Tinggi</div>
                </div>

                <!-- Floating Stat 2: Dosen (Top Right) -->
                <div class="absolute -top-4 md:-top-8 -right-4 md:-right-[15%] z-20 bg-white shadow-xl rounded-xl md:rounded-2xl p-4 md:p-6 flex flex-col items-center justify-center transform rotate-3 hover:rotate-0 transition-transform duration-300 border border-slate-100 min-w-[130px] md:min-w-[200px]">
                    <div class="text-3xl md:text-5xl font-black text-amber-600 mb-1">
                        <span class="counter-value" data-target="{{ (int)str_replace('.', '', $konten->get('stat_jumlah_dosen')?->nilai ?: '31169') }}">0</span>
                    </div>
                    <div class="text-[10px] md:text-xs font-bold text-slate-500 uppercase tracking-widest text-center">Dosen Aktif</div>
                </div>

                <!-- Floating Stat 3: Mahasiswa (Bottom Left) -->
                <div class="absolute -bottom-4 md:-bottom-16 lg:-bottom-24 -left-4 md:-left-[15%] z-20 bg-white shadow-xl rounded-xl md:rounded-2xl p-4 md:p-6 flex flex-col items-center justify-center transform rotate-3 hover:rotate-0 transition-transform duration-300 border border-slate-100 min-w-[130px] md:min-w-[200px]">
                    <div class="text-3xl md:text-5xl font-black text-sky-600 mb-1">
                        <span class="counter-value" data-target="{{ (int)preg_replace('/[^0-9]/', '', $konten->get('stat_jumlah_mahasiswa')?->nilai ?: '420') }}">0</span>
                    </div>
                    <div class="text-[10px] md:text-xs font-bold text-slate-500 uppercase tracking-widest text-center">Mahasiswa</div>
                </div>

                <!-- Floating Stat 4: Prodi (Bottom Right) -->
                <div class="absolute -bottom-4 md:-bottom-16 lg:-bottom-24 -right-4 md:-right-[15%] z-20 bg-white shadow-xl rounded-xl md:rounded-2xl p-4 md:p-6 flex flex-col items-center justify-center transform -rotate-3 hover:rotate-0 transition-transform duration-300 border border-slate-100 min-w-[130px] md:min-w-[200px]">
                    <div class="text-3xl md:text-5xl font-black text-blue-800 mb-1">
                        <span class="counter-value" data-target="{{ (int)str_replace('.', '', $konten->get('stat_jumlah_prodi')?->nilai ?: '1713') }}">0</span>
                    </div>
                    <div class="text-[10px] md:text-xs font-bold text-slate-500 uppercase tracking-widest text-center">Program Studi</div>
                </div>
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
                        <div class="mt-auto flex flex-wrap items-center gap-4 w-full border-t border-slate-100 pt-4">
                            <a href="{{ route('episode.show', $episode->id) }}" class="inline-flex items-center text-sm font-bold group/link" style="color: {{ $episode->warna }}">
                                Lihat Detail
                                <svg class="w-4 h-4 ml-1 transform group-hover/link:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                            </a>
                            
                            @if($episode->link)
                            <a href="{{ $episode->link }}" target="_blank" class="inline-flex items-center text-sm font-bold group/link" style="color: {{ $episode->warna }}">
                                Masuk Aplikasi
                                <svg class="w-4 h-4 ml-1 transform group-hover/link:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                            </a>
                            @endif
                        </div>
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
            const duration = 2000; 
            const frameDuration = 1000 / 60; 
            const totalFrames = Math.round(duration / frameDuration);
            let frame = 0;
            
            const easeOutQuad = t => t * (2 - t);
            
            const countInterval = setInterval(() => {
                frame++;
                const progress = easeOutQuad(frame / totalFrames);
                const currentCount = Math.round(target * progress);
                
                counter.innerText = formatNumber(currentCount);
                
                if (frame === totalFrames) {
                    clearInterval(countInterval);
                    counter.innerText = formatNumber(target);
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
