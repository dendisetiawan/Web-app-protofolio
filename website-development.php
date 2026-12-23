<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio Website Development — WanterSolutions</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        wire: '#0284c7',   /* Biru Accent */
                        ink: '#0f172a',    /* Dark Text/Background */
                        slate: '#64748b',  /* Body Text */
                        glass: 'rgba(255, 255, 255, 0.7)',
                    },
                    boxShadow: {
                        'glow': '0 0 25px -5px rgba(2, 132, 199, 0.25)',
                        'glow-sm': '0 0 15px -3px rgba(2, 132, 199, 0.2)',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translate(0px, 0px) scale(1)' },
                            '33%': { transform: 'translate(30px, -50px) scale(1.1)' },
                            '66%': { transform: 'translate(-20px, 20px) scale(0.9)' },
                        },
                        gridMove: {
                            '0%': { backgroundPosition: '0 0' },
                            '100%': { backgroundPosition: '40px 40px' },
                        }
                    },
                    animation: {
                        'float-slow': 'float 12s ease-in-out infinite',
                        'float-reverse': 'float 15s ease-in-out infinite reverse',
                        'grid-slow': 'gridMove 20s linear infinite',
                    }
                }
            }
        }
    </script>
    <style>
        /* Pattern Grid Bergerak */
        .bg-grid-animated {
            background-size: 40px 40px;
            background-image: 
                linear-gradient(to right, rgba(15, 23, 42, 0.04) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(15, 23, 42, 0.04) 1px, transparent 1px);
        }

        /* Sembunyikan elemen bawaan Google Translate agar rapi */
        .goog-te-banner-frame, .goog-te-balloon-frame, #goog-gt-tt { 
            display: none !important; 
        }
        body { 
            top: 0px !important; 
        }
        .goog-te-gadget {
            font-size: 0 !important;
        }
        .goog-te-combo {
            margin: 0 !important;
        }
        .skiptranslate {
            display: none !important;
        }
        body > .skiptranslate {
            display: none !important;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate font-sans antialiased selection:bg-wire selection:text-white relative overflow-x-hidden">

    <!-- BACKGROUND ANIMATED PATTERN & GLOW -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <div id="mouse-spotlight" class="absolute inset-0 transition-opacity duration-500 opacity-70" style="background: radial-gradient(600px circle at 0px 0px, rgba(2, 132, 199, 0.08), transparent 80%);"></div>
        <div class="absolute inset-0 bg-grid-animated animate-grid-slow opacity-80"></div>
        <div class="absolute -top-24 -left-20 w-96 h-96 bg-wire/20 rounded-full blur-3xl animate-float-slow"></div>
        <div class="absolute top-1/3 -right-20 w-[30rem] h-[30rem] bg-sky-300/30 rounded-full blur-3xl animate-float-reverse"></div>
        <div class="absolute -bottom-20 left-1/4 w-96 h-96 bg-indigo-300/20 rounded-full blur-3xl animate-float-slow"></div>
    </div>

    <!-- WRAPPER UNTUK KONTEN UTAMA -->
    <div class="relative z-10">

        <!-- HERO SECTION -->
        <section class="relative pt-24 pb-20 px-6 overflow-hidden">
            <div class="max-w-7xl mx-auto relative z-10">
                
                <!-- NAVIGATION TOP BAR -->
                <div class="flex items-center justify-between mb-8">
                    <a href="index.php" class="group inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/80 backdrop-blur-md border border-slate/15 text-xs font-mono font-semibold text-slate hover:text-wire hover:border-wire/40 hover:shadow-glow-sm transition-all duration-300">
                        <svg class="w-4 h-4 transition-transform duration-200 group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        <span>Kembali ke Beranda</span>
                    </a>

                    <!-- TOMBOL TRANSLATE BAHASA -->
                    <div class="inline-flex items-center p-1 rounded-xl bg-white/80 backdrop-blur-md border border-slate/15 shadow-sm font-mono text-xs font-semibold">
                        <button type="button" onclick="setLanguage('id')" id="lang-id" class="lang-btn px-3 py-1.5 rounded-lg transition-all text-wire font-bold bg-wire/10">ID</button>
                        <span class="text-slate/30">|</span>
                        <button type="button" onclick="setLanguage('en')" id="lang-en" class="lang-btn px-3 py-1.5 rounded-lg transition-all text-slate hover:text-wire">EN</button>
                        <span class="text-slate/30">|</span>
                        <button type="button" onclick="setLanguage('ar')" id="lang-ar" class="lang-btn px-3 py-1.5 rounded-lg transition-all text-slate hover:text-wire">AR</button>
                    </div>
                </div>

                <div class="text-center">
                    <span class="inline-block px-3 py-1 rounded-full bg-wire/10 border border-wire/20 font-mono text-xs text-wire tracking-widest uppercase mb-4 backdrop-blur-sm">// PORTOFOLIO KAMI</span>
                    <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-extrabold text-ink tracking-tight">
                        Website Development Showcase
                    </h1>
                    <p class="mt-6 text-lg text-slate max-w-2xl mx-auto leading-relaxed">
                        Koleksi aplikasi web custom, e-commerce, dan sistem informasi berkinerja tinggi dengan arsitektur modern, aman, serta skalabel.
                    </p>
                </div>
            </div>
        </section>

        <!-- MAIN PORTFOLIO SECTION -->
        <section class="pb-28 px-6">
            <div class="max-w-7xl mx-auto">
                
                <!-- FILTER BUTTONS -->
                <div id="portfolio-filters" class="flex flex-wrap items-center justify-center gap-3 mb-14">
                    <button data-filter="all" class="filter-btn px-5 py-2.5 rounded-full text-xs font-mono font-semibold bg-wire text-white shadow-glow-sm hover:scale-105 transition-all">Semua Proyek</button>
                    <button data-filter="web-app" class="filter-btn px-5 py-2.5 rounded-full text-xs font-mono font-semibold bg-white/80 backdrop-blur-md border border-slate/15 text-slate hover:border-wire hover:text-wire hover:scale-105 transition-all">Web App</button>
                    <button data-filter="e-commerce" class="filter-btn px-5 py-2.5 rounded-full text-xs font-mono font-semibold bg-white/80 backdrop-blur-md border border-slate/15 text-slate hover:border-wire hover:text-wire hover:scale-105 transition-all">E-Commerce</button>
                    <button data-filter="company-profile" class="filter-btn px-5 py-2.5 rounded-full text-xs font-mono font-semibold bg-white/80 backdrop-blur-md border border-slate/15 text-slate hover:border-wire hover:text-wire hover:scale-105 transition-all">Company Profile</button>
                    <button data-filter="manufacture" class="filter-btn px-5 py-2.5 rounded-full text-xs font-mono font-semibold bg-white/80 backdrop-blur-md border border-slate/15 text-slate hover:border-wire hover:text-wire hover:scale-105 transition-all">Manufacture</button>
                    <button data-filter="health" class="filter-btn px-5 py-2.5 rounded-full text-xs font-mono font-semibold bg-white/80 backdrop-blur-md border border-slate/15 text-slate hover:border-wire hover:text-wire hover:scale-105 transition-all">Health</button>
                    <button data-filter="education" class="filter-btn px-5 py-2.5 rounded-full text-xs font-mono font-semibold bg-white/80 backdrop-blur-md border border-slate/15 text-slate hover:border-wire hover:text-wire hover:scale-105 transition-all">Education</button>
                </div>

                <!-- PORTFOLIO GRID -->
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <?php include 'niche/manufacture.php'; ?>
                    <?php include 'niche/health.php'; ?>
                    <?php include 'niche/ecommerce.php'; ?>
                    <?php include 'niche/web-app.php'; ?>
                    <?php include 'niche/company-profile.php'; ?>
                    <?php include 'niche/education.php'; ?>
                </div>
            </div>
        </section>

    </div>

    <!-- WIDGET GOOGLE TRANSLATE (TERSEMBUNYI) -->
    <div id="google_translate_element" style="display:none;"></div>

    <!-- SCRIPT GOOGLE TRANSLATE ENGINE -->
    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'id',
                includedLanguages: 'id,en,ar',
                autoDisplay: false
            }, 'google_translate_element');
        }

        // Fungsi Trigger Ganti Bahasa
        function setLanguage(langCode) {
            // Update Tampilan Tombol Aktif
            document.querySelectorAll('.lang-btn').forEach(btn => {
                btn.classList.remove('text-wire', 'font-bold', 'bg-wire/10');
                btn.classList.add('text-slate');
            });

            const activeBtn = document.getElementById('lang-' + langCode);
            if (activeBtn) {
                activeBtn.classList.remove('text-slate');
                activeBtn.classList.add('text-wire', 'font-bold', 'bg-wire/10');
            }

            // Eksekusi Pilihan pada Dropdown Google Translate
            const selectElem = document.querySelector('.goog-te-combo');
            if (selectElem) {
                selectElem.value = langCode;
                selectElem.dispatchEvent(new Event('change'));
            } else {
                // Jika widget belum terikat sepenuhnya, coba beri cookie & reload ringan
                document.cookie = "googtrans=/id/" + langCode + "; path=/;";
                location.reload();
            }
        }
    </script>
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

    <!-- SCRIPT FILTER PORTFOLIO & SPOTLIGHT MOUSE -->
    <script>
        // 1. Mouse Spotlight
        const spotlight = document.getElementById('mouse-spotlight');
        if (spotlight) {
            document.addEventListener('mousemove', (e) => {
                spotlight.style.background = `radial-gradient(600px circle at ${e.clientX}px ${e.clientY}px, rgba(2, 132, 199, 0.12), transparent 80%)`;
            });
        }

        // 2. Filter Portfolio
        document.addEventListener('DOMContentLoaded', function () {
            const filterButtons = document.querySelectorAll('#portfolio-filters .filter-btn');
            const portfolioItems = document.querySelectorAll('.portfolio-item');

            filterButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const filterValue = this.getAttribute('data-filter');

                    portfolioItems.forEach(item => {
                        const itemCategory = item.getAttribute('data-category') || item.getAttribute('data-filter');

                        if (filterValue === 'all' || itemCategory === filterValue) {
                            item.style.display = 'block';
                        } else {
                            item.style.display = 'none';
                        }
                    });

                    // Update Style Tombol
                    filterButtons.forEach(btn => {
                        btn.classList.remove('bg-wire', 'text-white', 'shadow-glow-sm');
                        btn.classList.add('bg-white/80', 'text-slate', 'border', 'border-slate/15');
                    });

                    this.classList.remove('bg-white/80', 'text-slate', 'border', 'border-slate/15');
                    this.classList.add('bg-wire', 'text-white', 'shadow-glow-sm');
                });
            });
        });
    </script>
<a href="https://wa.me/628815181563?text=Halo%20Wanter%20Solutions,%20saya%20ingin%20konsultasi" 
   target="_blank" 
   rel="noopener noreferrer" 
   class="fixed bottom-6 right-6 z-50 flex items-center gap-2.5 rounded-full bg-white pl-4 pr-3 py-2 shadow-2xl transition-all duration-300 hover:scale-105 group border border-slate/10"
   aria-label="Hubungi Admin via WhatsApp">
    
    <!-- Teks Hubungi Admin (Hover berubah jadi warna biru web / wire) -->
    <span class="text-sm font-semibold text-ink group-hover:text-wire transition-colors duration-200">
        Hubungi Admin
    </span>

    <!-- Logo WhatsApp Original (Warna Hijau Asli WA) -->
    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#25D366] text-white shadow-md transition-transform duration-300 group-hover:rotate-12">
        <svg class="h-6 w-6 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.842-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
        </svg>
    </span>
</a>

</body>
</html>