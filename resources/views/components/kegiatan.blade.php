<section id="kegiatan" class="py-20 bg-sky-50/50 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 md:px-12 relative z-10">
        <div class="flex flex-col md:flex-row justify-between items-end mb-8">
            <div class="max-w-2xl">
                <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4 leading-snug">Jejak Langkah <span class="text-gradasi-primary relative">Kegiatan<span class="absolute -top-1 -right-3 flex h-3 w-3"></span></span></h2>
                <p class="text-base md:text-lg text-slate-600 leading-relaxed">Rekam jejak aksi nyata kolaborasi Pentahelix, mencakup program strategis yang telah tuntas, sedang berjalan, maupun rencana perluasan wilayah berikutnya.</p>
            </div>
        </div>

        @php
            $currentTab = request('kategori', 'semua');
        @endphp
        <!-- Tabs -->
        <div class="flex flex-wrap gap-2 mb-10 border-b border-slate-200 pb-2">
            <a href="?kategori=semua#kegiatan" class="{{ $currentTab === 'semua' ? 'bg-gradasi-primary text-white border-gradasi-primary' : 'bg-white text-slate-600 border-slate-200 hover:border-gradasi-primary hover:text-gradasi-primary' }} px-5 py-2 rounded-full border text-sm font-semibold transition-colors">Semua</a>
            <a href="?kategori=berlangsung#kegiatan" class="{{ $currentTab === 'berlangsung' ? 'bg-blue-500 text-white border-blue-500' : 'bg-white text-slate-600 border-slate-200 hover:border-blue-500 hover:text-blue-500' }} px-5 py-2 rounded-full border text-sm font-semibold transition-colors">Sedang Berlangsung</a>
            <a href="?kategori=akan_datang#kegiatan" class="{{ $currentTab === 'akan_datang' ? 'bg-slate-500 text-white border-slate-500' : 'bg-white text-slate-600 border-slate-200 hover:border-slate-500 hover:text-slate-500' }} px-5 py-2 rounded-full border text-sm font-semibold transition-colors">Akan Datang</a>
            <a href="?kategori=selesai#kegiatan" class="{{ $currentTab === 'selesai' ? 'bg-emerald-500 text-white border-emerald-500' : 'bg-white text-slate-600 border-slate-200 hover:border-emerald-500 hover:text-emerald-500' }} px-5 py-2 rounded-full border text-sm font-semibold transition-colors">Selesai</a>
        </div>

        @if($kegiatanList->isEmpty())
            <div class="text-center py-16 text-slate-400">
                <svg class="w-16 h-16 mx-auto mb-4 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <p>Belum ada kegiatan yang dipublikasikan.</p>
            </div>
        @else
            {{-- Carousel Container --}}
            <div class="swiper kegiatan-swiper !pb-14">
                <div class="swiper-wrapper">
                    @foreach($kegiatanList as $kegiatan)
                        <div class="swiper-slide h-auto">
                            <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-shadow border border-slate-200 flex flex-col group h-full">
                                {{-- Thumbnail --}}
                                <div class="relative h-48 overflow-hidden bg-slate-100 shrink-0">
                                    @if($kegiatan->thumbnail)
                                        <img src="{{ asset('storage/' . $kegiatan->thumbnail) }}"
                                             alt="{{ $kegiatan->judul }}"
                                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gradasi-primary/10 to-gradasi-secondary/10">
                                            <span class="text-4xl font-bold text-gradasi-primary/30">Ep.{{ $kegiatan->episode }}</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="p-6 flex flex-col flex-1">
                                    <div class="flex flex-wrap gap-2 mb-3">
                                        <span class="inline-block px-3 py-1 bg-slate-50 text-slate-600 border border-slate-200 text-xs font-bold uppercase tracking-wider rounded-full">
                                            @if($kegiatan->episode)
                                                {{ $kegiatan->episode->nama }} – {{ $kegiatan->episode->judul }}
                                            @else
                                                Umum
                                            @endif
                                        </span>
                                        @if($kegiatan->status === 'Berlangsung')
                                            <span class="inline-block px-3 py-1 bg-blue-50 border border-blue-100 text-blue-600 text-xs font-bold uppercase tracking-wider rounded-full">Berlangsung</span>
                                        @elseif($kegiatan->status === 'Akan Datang')
                                            <span class="inline-block px-3 py-1 bg-white border border-slate-200 text-slate-500 text-xs font-bold uppercase tracking-wider rounded-full">Akan Datang</span>
                                        @else
                                            <span class="inline-block px-3 py-1 bg-slate-50 border border-slate-200 text-slate-500 text-xs font-bold uppercase tracking-wider rounded-full">Selesai</span>
                                        @endif
                                    </div>
                                    <h3 class="text-lg font-bold text-slate-900 mb-4 leading-tight">{{ $kegiatan->judul }}</h3>
                                    
                                    <ul class="space-y-2 mb-6 mt-auto">
                                        @if($kegiatan->lokasi)
                                            <li class="flex items-start gap-2 text-sm text-slate-600">
                                                <svg class="w-4 h-4 text-slate-400 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                                <span>{{ $kegiatan->lokasi }}</span>
                                            </li>
                                        @endif
                                        @if($kegiatan->jumlah_pt)
                                            <li class="flex items-start gap-2 text-sm text-slate-600">
                                                <svg class="w-4 h-4 text-slate-400 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                                                <span>{{ $kegiatan->jumlah_pt }} Perguruan Tinggi</span>
                                            </li>
                                        @endif
                                        @if($kegiatan->jumlah_mahasiswa)
                                            <li class="flex items-start gap-2 text-sm text-slate-600">
                                                <svg class="w-4 h-4 text-slate-400 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                                                <span>{{ number_format($kegiatan->jumlah_mahasiswa, 0, ',', '.') }} Mahasiswa</span>
                                            </li>
                                        @endif
                                    </ul>
                                    
                                    <a href="{{ route('kegiatan.show', $kegiatan->id) }}" class="block text-center w-full mt-4 py-2.5 px-4 bg-slate-50 text-slate-600 text-sm font-bold rounded-xl hover:bg-gradasi-primary hover:text-white transition-colors border border-slate-200 hover:border-gradasi-primary shrink-0">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <!-- Pagination -->
                <div class="swiper-pagination"></div>
            </div>

            @if($kegiatanList->hasPages())
                <div class="mt-12">
                    {{ $kegiatanList->links() }}
                </div>
            @endif
        @endif
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const kegiatanSwiper = new Swiper('.kegiatan-swiper', {
            slidesPerView: 1,
            spaceBetween: 24,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
                dynamicBullets: true,
            },
            breakpoints: {
                768: {
                    slidesPerView: 2,
                    spaceBetween: 24,
                },
                1024: {
                    slidesPerView: 3,
                    spaceBetween: 32,
                },
            },
        });
    });
</script>
