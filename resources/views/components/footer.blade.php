<footer class="bg-gradasi-dark text-gray-300 pt-16 pb-8 border-t-4 border-gradasi-secondary">
    <div class="max-w-7xl mx-auto px-6 md:px-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
            <!-- Brand & About -->
            <div class="lg:col-span-1">
                <div class="flex items-center gap-4 mb-6">
                    <!-- Teks GRADASI sebagai pengganti logo gambar -->
                    <span class="text-3xl font-extrabold text-white tracking-wider opacity-90">GRADASI</span>
                </div>
                <p class="text-sm text-gray-400 leading-relaxed mb-6">
                    Gotong Royong Akademisi Bersinergi dan Berinovasi. Mewujudkan kolaborasi pentahelix dalam menyelesaikan berbagai isu strategis di Jawa Barat dan Banten.</p>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-white font-bold mb-6 uppercase tracking-wider text-sm">Tautan Cepat</h3>
                <ul class="space-y-3">
                    <li><a href="#beranda"  class="text-gray-400 hover:text-gradasi-secondary transition-colors text-sm">Beranda</a></li>
                    <li><a href="#tentang"  class="text-gray-400 hover:text-gradasi-secondary transition-colors text-sm">Tentang GRADASI</a></li>
                    <li><a href="#program"  class="text-gray-400 hover:text-gradasi-secondary transition-colors text-sm">Program Unggulan</a></li>
                    <li><a href="#kegiatan" class="text-gray-400 hover:text-gradasi-secondary transition-colors text-sm">Kegiatan</a></li>
                    <li><a href="#galeri"   class="text-gray-400 hover:text-gradasi-secondary transition-colors text-sm">Galeri Kegiatan</a></li>
                </ul>
            </div>

            <!-- Portals -->
            <div>
                <h3 class="text-white font-bold mb-6 uppercase tracking-wider text-sm">Pilar Program</h3>
                <ul class="space-y-3">
                    @php
                        $footerEpisodes = \App\Models\Episode::active()->orderBy('urutan')->get();
                    @endphp
                    @foreach($footerEpisodes as $episode)
                        <li>
                            <a href="{{ $episode->link ?: '#' }}" {{ $episode->link ? 'target="_blank"' : '' }} class="text-gray-400 hover:text-gradasi-secondary transition-colors text-sm flex items-center gap-2">
                                {{ $episode->nama }}: {{ $episode->judul }} 
                                @if($episode->link)
                                    <svg class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h3 class="text-white font-bold mb-6 uppercase tracking-wider text-sm">Hubungi Kami</h3>
                <ul class="space-y-4">
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-gradasi-secondary shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span class="text-sm text-gray-400">Jl. Penghulu H. Hasan Mustofa No.38, Cikutra, Kec. Cibeunying Kidul, Kota Bandung, Jawa Barat 40124</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-gradasi-secondary shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span class="text-sm text-gray-400">info@lldikti4.or.id</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-white/10 pt-8 mt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-sm text-gray-500">
                &copy; {{ date('Y') }} LLDIKTI Wilayah IV. Hak Cipta Dilindungi.
            </p>
            
            <!-- Social Media Icons -->
            <div class="flex items-center gap-4">
                <!-- Facebook -->
                <a href="https://www.facebook.com/lldiktiwilayah4/" target="_blank" class="text-gray-500 hover:text-gradasi-secondary transition-colors">
                    <span class="sr-only">Facebook</span>
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" />
                    </svg>
                </a>
                <!-- Twitter / X -->
                <a href="https://x.com/lldiktiwilayah4?ref_src=twsrc%5Egoogle%7Ctwcamp%5Eserp%7Ctwgr%5Eauthor" target="_blank" class="text-gray-500 hover:text-gradasi-secondary transition-colors">
                    <span class="sr-only">Twitter</span>
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                    </svg>
                </a>
                <!-- YouTube -->
                <a href="https://www.youtube.com/@LLDIKTIWilayahIV" target="_blank" class="text-gray-500 hover:text-gradasi-secondary transition-colors">
                    <span class="sr-only">YouTube</span>
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill-rule="evenodd" d="M21.582 6.186a2.64 2.64 0 00-1.859-1.874C18.082 3.84 12 3.84 12 3.84s-6.082 0-7.723.472A2.64 2.64 0 002.418 6.186C1.945 7.844 1.945 12 1.945 12s0 4.156.473 5.814a2.64 2.64 0 001.859 1.874c1.641.472 7.723.472 7.723.472s6.082 0 7.723-.472a2.64 2.64 0 001.859-1.874c.473-1.658.473-5.814.473-5.814s0-4.156-.473-5.814zM9.96 15.358V8.642l5.889 3.358-5.889 3.358z" clip-rule="evenodd" />
                    </svg>
                </a>
                <!-- TikTok -->
                <a href="https://www.tiktok.com/@lldiktiwilayah4" target="_blank" class="text-gray-500 hover:text-gradasi-secondary transition-colors">
                    <span class="sr-only">TikTok</span>
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/>
                    </svg>
                </a>
                <!-- Instagram -->
                <a href="https://www.instagram.com/lldiktiwilayah4/" target="_blank" class="text-gray-500 hover:text-gradasi-secondary transition-colors">
                    <span class="sr-only">Instagram</span>
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.46 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</footer>