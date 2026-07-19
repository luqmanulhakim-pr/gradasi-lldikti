@php
    $isHome = request()->routeIs('home') || request()->path() == '/';
@endphp

<header id="main-navbar" class="fixed w-full top-0 z-50 transition-all duration-300 {{ $isHome ? 'bg-transparent border-b border-transparent' : 'bg-white/90 backdrop-blur-md border-b border-slate-100 shadow-sm scrolled' }}">
    <div class="max-w-7xl mx-auto px-6 md:px-12">
        <div class="flex justify-between items-center h-16 sm:h-20">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex-shrink-0 flex items-center gap-2 sm:gap-3">
                <div class="flex items-center gap-2 sm:gap-3 transition-colors duration-300 logo-bg">
                    <img src="{{ asset('images/Gradasi.png') }}" alt="Logo GRADASI" class="h-10 sm:h-14 w-auto drop-shadow-sm">
                </div>
                <div class="hidden md:block ml-1 border-l pl-3 logo-text-container transition-colors duration-300">
                    <h1 class="text-lg font-bold leading-tight tracking-tight logo-title transition-colors duration-300">GRADASI</h1>
                    <p class="text-[10px] font-semibold tracking-wide uppercase mt-0.5 logo-subtitle transition-colors duration-300">LLDIKTI Wilayah IV</p>
                </div>
            </a>

            <!-- Desktop Menu -->
            <nav class="hidden md:flex space-x-8">
                <a href="{{ route('home') }}#beranda"
                   class="font-medium transition-colors text-sm nav-link">
                    Beranda
                </a>
                <a href="{{ route('home') }}#tentang"
                   class="font-medium transition-colors text-sm nav-link">
                    Tentang
                </a>
                <a href="{{ route('home') }}#program"
                   class="font-medium transition-colors text-sm nav-link">
                    Program
                </a>
                <a href="{{ route('home') }}#kegiatan"
                   class="font-medium transition-colors text-sm nav-link">
                    Kegiatan
                </a>
                <a href="{{ route('home') }}#galeri"
                   class="font-medium transition-colors text-sm nav-link">
                    Galeri
                </a>
            </nav>

            <!-- Mobile Menu Button -->
            <div class="md:hidden flex items-center">
                <button type="button" id="mobile-menu-btn" class="mobile-btn-icon focus:outline-none transition-colors">
                    <svg id="icon-hamburger" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg id="icon-close" class="h-7 w-7 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu Overlay -->
    <div id="mobile-menu" class="md:hidden absolute top-16 sm:top-20 left-0 w-full bg-white border-b border-slate-100 shadow-lg hidden flex-col">
        <nav class="flex flex-col px-6 py-4 space-y-1">
            <a href="{{ route('home') }}#beranda" class="px-3 py-2.5 rounded-xl text-slate-600 hover:text-gradasi-primary hover:bg-slate-50 font-medium transition-colors">Beranda</a>
            <a href="{{ route('home') }}#tentang" class="px-3 py-2.5 rounded-xl text-slate-600 hover:text-gradasi-primary hover:bg-slate-50 font-medium transition-colors">Tentang</a>
            <a href="{{ route('home') }}#program" class="px-3 py-2.5 rounded-xl text-slate-600 hover:text-gradasi-primary hover:bg-slate-50 font-medium transition-colors">Program</a>
            <a href="{{ route('home') }}#kegiatan" class="px-3 py-2.5 rounded-xl text-slate-600 hover:text-gradasi-primary hover:bg-slate-50 font-medium transition-colors">Kegiatan</a>
            <a href="{{ route('home') }}#galeri" class="px-3 py-2.5 rounded-xl text-slate-600 hover:text-gradasi-primary hover:bg-slate-50 font-medium transition-colors">Galeri</a>
        </nav>
    </div>
</header>

<style>
    @if($isHome)
        /* Transparent state (default for home at top) */
        #main-navbar .nav-link {
            color: rgba(255, 255, 255, 0.85);
            text-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }
        #main-navbar .nav-link:hover {
            color: rgba(255, 255, 255, 1);
        }
        #main-navbar .nav-link.active {
            color: rgba(255, 255, 255, 1);
            font-weight: 600;
        }
        #main-navbar .mobile-btn-icon {
            color: rgba(255, 255, 255, 0.9);
            filter: drop-shadow(0 1px 2px rgba(0,0,0,0.1));
        }
        #main-navbar .logo-title {
            color: white;
            text-shadow: 0 1px 2px rgba(0,0,0,0.2);
        }
        #main-navbar .logo-subtitle {
            color: rgba(255, 255, 255, 0.9);
            text-shadow: 0 1px 2px rgba(0,0,0,0.2);
        }
        #main-navbar .logo-text-container {
            border-color: rgba(255, 255, 255, 0.3);
        }
    @endif

    /* Scrolled state (always active on non-home pages) */
    #main-navbar.scrolled {
        background-color: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(12px);
        border-color: #f1f5f9;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    }
    #main-navbar.scrolled .logo-bg {
        background-color: transparent;
        padding-left: 0;
        padding-right: 0;
    }
    #main-navbar.scrolled .nav-link {
        color: #475569; /* slate-600 */
        text-shadow: none;
    }
    #main-navbar.scrolled .nav-link:hover {
        color: #0ea5e9; /* gradasi-primary */
    }
    #main-navbar.scrolled .nav-link.active {
        color: #0ea5e9;
        font-weight: 600;
    }
    #main-navbar.scrolled .mobile-btn-icon {
        color: #334155; /* slate-700 */
        filter: none;
    }
    #main-navbar.scrolled .logo-title {
        color: #0ea5e9; /* gradasi-primary */
        text-shadow: none;
    }
    #main-navbar.scrolled .logo-subtitle {
        color: #f59e0b; /* gradasi-secondary */
        text-shadow: none;
    }
    #main-navbar.scrolled .logo-text-container {
        border-color: #e2e8f0; /* slate-200 */
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');
        const iconHamburger = document.getElementById('icon-hamburger');
        const iconClose = document.getElementById('icon-close');
        const navbar = document.getElementById('main-navbar');
        const isHome = {{ $isHome ? 'true' : 'false' }};

        if (isHome) {
            window.addEventListener('scroll', () => {
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled', 'bg-white/95', 'backdrop-blur-md', 'shadow-sm', 'border-slate-100');
                    navbar.classList.remove('bg-transparent', 'border-transparent');
                } else {
                    navbar.classList.remove('scrolled', 'bg-white/95', 'backdrop-blur-md', 'shadow-sm', 'border-slate-100');
                    navbar.classList.add('bg-transparent', 'border-transparent');
                }
            });
        }

        if (btn && menu) {
            btn.addEventListener('click', () => {
                const isHidden = menu.classList.contains('hidden');

                menu.classList.toggle('hidden', !isHidden);
                menu.classList.toggle('flex', isHidden);
                iconHamburger.classList.toggle('hidden', isHidden);
                iconClose.classList.toggle('hidden', !isHidden);
                
                if (isHome && window.scrollY <= 50) {
                    if (isHidden) {
                        navbar.classList.add('scrolled', 'bg-white/95');
                        navbar.classList.remove('bg-transparent');
                    } else {
                        navbar.classList.remove('scrolled', 'bg-white/95');
                        navbar.classList.add('bg-transparent');
                    }
                }
            });
        }

        document.addEventListener('click', (e) => {
            if (btn && menu && !btn.contains(e.target) && !menu.contains(e.target)) {
                menu.classList.add('hidden');
                menu.classList.remove('flex');
                iconHamburger.classList.remove('hidden');
                iconClose.classList.add('hidden');
                
                if (isHome && window.scrollY <= 50) {
                    navbar.classList.remove('scrolled', 'bg-white/95');
                    navbar.classList.add('bg-transparent');
                }
            }
        });
    });
</script>
