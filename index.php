<?php
// Load koneksi database (cek ketersediaan file koneksi)
if (file_exists('koneksi.php')) {
    include 'koneksi.php';
}

$site = [];

// Jalankan query hanya jika koneksi $conn berhasil diset
if (isset($conn) && $conn) {
    $query = mysqli_query($conn, "SELECT * FROM settings");
    if ($query) {
        while ($row = mysqli_fetch_assoc($query)) {
            $site[$row['meta_key']] = $row['meta_value'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wanter Solutions — IT Consulting & Web Development</title>
    <meta name="description" content="Wanter Solutions membangun, menguji, dan mengamankan infrastruktur digital perusahaan Anda — dari kode hingga cloud.">
<meta name="description" content="Wanter Solutions menyediakan layanan pembuatan website, pengembangan software, dan solusi IT tepercaya untuk bisnis Anda.">
    <!-- 1. Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
<!-- Favicon untuk Tab Browser & Hasil Pencarian Google -->
<link rel="icon" type="image/png" href="/img/logo3.png">
<link rel="shortcut icon" href="/img/logo3.png" type="image/x-icon">
<link rel="apple-touch-icon" href="/img/logo3.png">
    <!-- 2. CSS Lokal & Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="index.css">

    <!-- 3. JS Lokal (Memuat tailwind.config & googleTranslateElementInit) -->
    <script src="index.js"></script>

    <!-- 4. Script External / CDN Pihak Ketiga -->
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
<script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "Wanter Solutions",
      "url": "https://wantersolutions.com",
      "parentOrganization": {
        "@type": "Organization",
        "name": "PT Onekspor Muda Sejahtera",
        "legalName": "PT Onekspor Muda Sejahtera"
      }
    }
    </script>
</head>

<body class="antialiased" x-data="{ mobileOpen: false, scrolled: false }" x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 24 })" @keydown.escape.window="mobileOpen = false">

    <header class="fixed top-0 inset-x-0 z-50 transition-all duration-300" :class="scrolled ? 'navbar-solid py-3' : 'bg-transparent py-5'">
        <nav class="max-w-7xl mx-auto px-6 flex items-center justify-between">
    <a href="#" class="flex items-center gap-2.5 group">
        <span class="relative flex h-9 w-9 items-center justify-center">
            <!-- Logo Gambar tanpa background kotak -->
            <img src="img/logo3.png" alt="Wanter Solutions Logo" class="h-full w-full object-contain">
        </span>
        <span class="font-display text-lg font-semibold tracking-tight text-ink">Wanter<span class="text-wire">Solutions</span></span>
    </a>

    <ul class="hidden lg:flex items-center gap-9 font-medium text-sm text-slate">
        <li><a href="#layanan" class="hover:text-wire transition-colors">Layanan</a></li>
        <li><a href="#keunggulan" class="hover:text-wire transition-colors">Keunggulan</a></li>
        <li><a href="#tentang" class="hover:text-wire transition-colors">Tentang Kami</a></li>
        <li><a href="#kontak" class="hover:text-wire transition-colors">Kontak</a></li>
    </ul>

    <div class="hidden lg:flex items-center gap-4">
        <span class="flex items-center gap-2 font-mono text-xs text-slate/70">
            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 pulse-dot"></span>
            Systems Operational
        </span>
        <!-- Custom Language Switcher Minimalis -->
        <!-- Tombol Switcher Bahasa -->
<div class="flex items-center gap-2 font-semibold text-xs text-slate">
    <button onclick="changeLanguage('id')" id="lang-id" class="lang-btn hover:text-wire transition-colors focus:outline-none">ID</button>
    <span class="text-slate/30">|</span>
    <button onclick="changeLanguage('en')" id="lang-en" class="lang-btn hover:text-wire transition-colors focus:outline-none">EN</button>
    <span class="text-slate/30">|</span>
    <button onclick="changeLanguage('ar')" id="lang-ar" class="lang-btn hover:text-wire transition-colors focus:outline-none">AR</button>
</div>

<!-- Container Google Translate (Wajib ada di mana saja, misal dekat footer/bottom body, disembunyikan) -->


        <!-- Container Google Translate (Disembunyikan total) -->
        <div id="google_translate_element" class="hidden"></div>
        <a href="#kontak" class="rounded-full bg-wire px-5 py-2.5 text-sm font-semibold text-white shadow-glow-sm hover:shadow-glow hover:bg-ink transition-all duration-300">
            Hubungi Kami
        </a>
    </div>

    <!-- Tombol Burger Mobile (Diganti ke SVG Murni agar pasti muncul) -->
    <button @click="mobileOpen = true" class="lg:hidden text-ink p-1 focus:outline-none" aria-label="Open Menu">
        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
    </button>
</nav>
</header>

<div x-cloak x-show="mobileOpen" x-transition:enter="transition-opacity ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 z-[60] bg-ink/30 backdrop-blur-sm lg:hidden" @click="mobileOpen = false"></div>

<div x-cloak x-show="mobileOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-250" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="fixed top-0 right-0 z-[70] h-full w-[78%] max-w-xs glass-strong lg:hidden flex flex-col justify-between">
    <div>
        <div class="flex items-center justify-between px-6 py-5 border-b border-wire/10">
            <span class="font-display font-semibold text-ink">Menu</span>
            <!-- Tombol Close (Diganti ke SVG Murni) -->
            <button @click="mobileOpen = false" class="text-slate p-1 focus:outline-none" aria-label="Close Menu">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <ul class="flex flex-col gap-1 px-4 py-6 font-medium text-slate">
            <li><a @click="mobileOpen = false" href="#layanan" class="block rounded-lg px-3 py-3 hover:bg-wire/5 hover:text-wire transition-colors">Layanan</a></li>
            <li><a @click="mobileOpen = false" href="#keunggulan" class="block rounded-lg px-3 py-3 hover:bg-wire/5 hover:text-wire transition-colors">Keunggulan</a></li>
            <li><a @click="mobileOpen = false" href="#tentang" class="block rounded-lg px-3 py-3 hover:bg-wire/5 hover:text-wire transition-colors">Tentang Kami</a></li>
            <li><a @click="mobileOpen = false" href="#kontak" class="block rounded-lg px-3 py-3 hover:bg-wire/5 hover:text-wire transition-colors">Kontak</a></li>
        </ul>
    </div>

    <!-- Bagian Bawah Menu Mobile (Penyesuaian Bahasa & Tombol CTA) -->
    <div class="p-6 border-t border-wire/10 flex flex-col gap-4">
        <div class="flex items-center justify-between font-semibold text-xs text-slate px-1">
            <span>Bahasa:</span>
            <div class="flex items-center gap-2">
                <button onclick="changeLanguage('id')" class="hover:text-wire transition-colors focus:outline-none">ID</button>
                <span class="text-slate/30">|</span>
                <button onclick="changeLanguage('en')" class="hover:text-wire transition-colors focus:outline-none">EN</button>
                <span class="text-slate/30">|</span>
                <button onclick="changeLanguage('ar')" class="hover:text-wire transition-colors focus:outline-none">AR</button>
            </div>
        </div>
        <a @click="mobileOpen = false" href="#kontak" class="w-full text-center rounded-full bg-wire px-5 py-2.5 text-sm font-semibold text-white shadow-glow hover:bg-wire/90 transition-all duration-200">
            Hubungi Kami
        </a>
    </div>
</div>

    <section class="relative pt-40 pb-28 px-6 overflow-hidden">
        <div class="absolute inset-0 grid-field"></div>
        <div class="orb absolute -top-24 left-1/4 h-96 w-96 rounded-full bg-wire"></div>
        <div class="orb absolute top-40 right-0 h-72 w-72 rounded-full bg-signal"></div>

        <div class="relative max-w-7xl mx-auto grid lg:grid-cols-[1.1fr_0.9fr] gap-16 items-center">
            <div>
                <div class="inline-flex items-center gap-2 rounded-full glass px-4 py-1.5 font-mono text-xs text-wire shadow-sm">
                    <i data-lucide="terminal-square" class="h-3.5 w-3.5"></i>
                    <?php echo $settings['hero_badge'] ?? 'IT CONSULTING & ENGINEERING PARTNER'; ?>
                </div>

                <h1 class="font-display mt-6 text-4xl sm:text-5xl lg:text-6xl font-semibold leading-[1.08] tracking-tight text-ink">
                    <?php echo $settings['hero_title_1'] ?? 'Kami membangun sistem yang'; ?>
                    <span class="text-gradient"><?php echo $settings['hero_title_2'] ?? 'tidak pernah tidur.'; ?></span>
                </h1>

                <p class="mt-6 max-w-xl text-base sm:text-lg text-slate leading-relaxed">
                    <?php echo $settings['hero_description'] ?? 'Wanter Solutions merancang, menguji, dan mengamankan fondasi digital perusahaan Anda — dari baris kode pertama hingga infrastruktur cloud yang berjalan 24/7.'; ?>
                </p>

                <div class="mt-10 flex flex-col sm:flex-row gap-4">
                    <a href="#kontak" class="group inline-flex items-center justify-center gap-2 rounded-full bg-wire px-7 py-3.5 font-semibold text-white shadow-glow-sm hover:shadow-glow hover:bg-ink transition-all duration-300">
                        Mulai Proyek Anda
                        <i data-lucide="arrow-up-right" class="h-4 w-4 transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5"></i>
                    </a>
                    <a href="#layanan" class="inline-flex items-center justify-center gap-2 rounded-full glass px-7 py-3.5 font-semibold text-ink hover:border-wire/40 transition-colors duration-300 shadow-sm">
                        Lihat Layanan
                    </a>
                </div>

                <div class="mt-14 grid grid-cols-3 max-w-md gap-6 border-t border-wire/15 pt-8">
                    <div>
                        <p class="font-display text-2xl font-semibold text-ink">120<span class="text-wire">+</span></p>
                        <p class="mt-1 font-mono text-[11px] uppercase tracking-wide text-slate/60">Proyek Rilis</p>
                    </div>
                    <div>
                        <p class="font-display text-2xl font-semibold text-ink">99.9<span class="text-wire">%</span></p>
                        <p class="mt-1 font-mono text-[11px] uppercase tracking-wide text-slate/60">Rata-rata Uptime</p>
                    </div>
                    <div>
                        <p class="font-display text-2xl font-semibold text-ink">0</p>
                        <p class="mt-1 font-mono text-[11px] uppercase tracking-wide text-slate/60">Insiden Kebocoran</p>
                    </div>
                </div>
            </div>

            <div x-data="wanterConsole()" x-init="start()" class="relative">
                <div class="console-dark rounded-2xl overflow-hidden shadow-glow">
                    <div class="flex items-center justify-between px-5 py-3 border-b border-signal/10 bg-white/[0.02]">
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full bg-rose-400/70"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-amber-300/70"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-emerald-400/70"></span>
                        </div>
                        <span class="font-mono text-[11px] text-frost/40" style="color:#8fb4d9">wanter-ops — live</span>
                    </div>

                    <div class="p-5 font-mono text-[12.5px] leading-relaxed h-44 overflow-hidden">
                        <template x-for="(line, i) in visibleLines" :key="i">
                            <p style="color:#c9defb">
                                <span class="text-signal/70">$</span> <span x-text="line"></span>
                            </p>
                        </template>
                        <p style="color:#c9defb"><span class="text-signal">$</span> <span class="caret text-signal">▌</span></p>
                    </div>

                    <div class="grid grid-cols-2 gap-px bg-signal/10 border-t border-signal/10">
                        <div class="px-5 py-4" style="background:#0d1626">
                            <p class="font-mono text-[10px] uppercase tracking-wide" style="color:#6f92bb">QA Automation</p>
                            <p class="mt-1 flex items-center gap-2 font-display text-lg text-white">
                                <span class="h-2 w-2 rounded-full bg-emerald-400 pulse-dot"></span>
                                <span x-text="testsPassed"></span>/312 lolos
                            </p>
                        </div>
                        <div class="px-5 py-4" style="background:#0d1626">
                            <p class="font-mono text-[10px] uppercase tracking-wide" style="color:#6f92bb">Security Scan</p>
                            <p class="mt-1 flex items-center gap-2 font-display text-lg text-white">
                                <span class="h-2 w-2 rounded-full bg-emerald-400 pulse-dot"></span>
                                Bersih
                            </p>
                        </div>
                        <div class="px-5 py-4" style="background:#0d1626">
                            <p class="font-mono text-[10px] uppercase tracking-wide" style="color:#6f92bb">Cloud Deploy</p>
                            <p class="mt-1 flex items-center gap-2 font-display text-lg text-white">
                                <i data-lucide="cloud" class="h-4 w-4 text-signal"></i> Sukses
                            </p>
                        </div>
                        <div class="px-5 py-4" style="background:#0d1626">
                            <p class="font-mono text-[10px] uppercase tracking-wide" style="color:#6f92bb">Latency</p>
                            <p class="mt-1 flex items-center gap-2 font-display text-lg text-white">
                                <span x-text="latency"></span>ms
                            </p>
                        </div>
                    </div>
                </div>

                <div class="absolute -bottom-6 -left-6 glass rounded-xl px-4 py-3 shadow-glow-sm hidden sm:flex items-center gap-2 font-mono text-xs text-slate">
                    <i data-lucide="shield-check" class="h-4 w-4 text-wire"></i>
                    Diaudit setiap 24 jam
                </div>
            </div>
        </div>
    </section>

<section id="layanan" class="relative py-28 px-6 border-t border-wire/10">
    <div class="max-w-7xl mx-auto">
        <div class="max-w-2xl">
            <span class="font-mono text-xs text-wire tracking-wide">// LAYANAN KAMI</span>
            <h2 class="font-display mt-4 text-3xl sm:text-4xl font-semibold text-ink">Empat pilar untuk sistem yang tangguh</h2>
            <p class="mt-4 text-slate leading-relaxed">Setiap layanan dirancang untuk saling menopang — kode yang solid, teruji, terinfrastruktur rapi, dan terlindungi dari ancaman.</p>
        </div>

        <div class="mt-14 grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- Card 1: Website Development -->
            <div class="glow-border group relative flex flex-col justify-between rounded-2xl glass p-7 shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:shadow-glow">
                <div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-wire/10 text-wire group-hover:bg-wire group-hover:text-white transition-colors duration-300">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                    </div>
                    <h3 class="font-display mt-6 text-lg font-semibold text-ink">Website Development</h3>
                    <p class="mt-3 text-sm text-slate leading-relaxed">Aplikasi web custom dengan performa tinggi menggunakan HTML, CSS, dan JavaScript modern dengan arsitektur yang skalabel.</p>
                </div>
                
                <!-- Button Lihat Portofolio -->
                <a href="website-development.php" class="relative z-10 cursor-pointer mt-6 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-wire px-4 py-2.5 text-xs font-semibold text-white shadow-glow-sm hover:bg-ink hover:shadow-glow transition-all duration-300 group/btn">
                    <span>Lihat Portofolio Kami</span>
                    <svg class="h-3.5 w-3.5 transition-transform duration-200 group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>

            <!-- Card 2: QA & Automated Testing -->
            <div class="glow-border group relative flex flex-col justify-between rounded-2xl glass p-7 shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:shadow-glow">
                <div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-wire/10 text-wire group-hover:bg-wire group-hover:text-white transition-colors duration-300">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    </div>
                    <h3 class="font-display mt-6 text-lg font-semibold text-ink">QA &amp; Automated Testing</h3>
                    <p class="mt-3 text-sm text-slate leading-relaxed">Pipeline pengujian otomatis end-to-end untuk memastikan setiap rilis bebas bug sebelum menyentuh pengguna.</p>
                </div>

                <!-- Button Lihat Portofolio -->
                <a href="qa-testing.php" class="relative z-10 cursor-pointer mt-6 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-wire px-4 py-2.5 text-xs font-semibold text-white shadow-glow-sm hover:bg-ink hover:shadow-glow transition-all duration-300 group/btn">
                    <span>Lihat Portofolio Kami</span>
                    <svg class="h-3.5 w-3.5 transition-transform duration-200 group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>

            <!-- Card 3: DevOps & Cloud -->
            <div class="glow-border group relative flex flex-col justify-between rounded-2xl glass p-7 shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:shadow-glow">
                <div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-wire/10 text-wire group-hover:bg-wire group-hover:text-white transition-colors duration-300">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"></path></svg>
                    </div>
                    <h3 class="font-display mt-6 text-lg font-semibold text-ink">DevOps &amp; Cloud</h3>
                    <p class="mt-3 text-sm text-slate leading-relaxed">Infrastruktur cloud yang terautomasi penuh — CI/CD, container orchestration, dan monitoring real-time.</p>
                </div>

                <!-- Button Lihat Portofolio -->
                <a href="devops-cloud.php" class="relative z-10 cursor-pointer mt-6 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-wire px-4 py-2.5 text-xs font-semibold text-white shadow-glow-sm hover:bg-ink hover:shadow-glow transition-all duration-300 group/btn">
                    <span>Lihat Portofolio Kami</span>
                    <svg class="h-3.5 w-3.5 transition-transform duration-200 group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>

            <!-- Card 4: Cyber Security Audit -->
            <div class="glow-border group relative flex flex-col justify-between rounded-2xl glass p-7 shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:shadow-glow">
                <div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-wire/10 text-wire group-hover:bg-wire group-hover:text-white transition-colors duration-300">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <h3 class="font-display mt-6 text-lg font-semibold text-ink">Cyber Security Audit</h3>
                    <p class="mt-3 text-sm text-slate leading-relaxed">Penetration testing menyeluruh dan audit keamanan untuk menutup celah sebelum dieksploitasi pihak lain.</p>
                </div>

                <!-- Button Lihat Portofolio -->
                <a href="cyber-security.php" class="relative z-10 cursor-pointer mt-6 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-wire px-4 py-2.5 text-xs font-semibold text-white shadow-glow-sm hover:bg-ink hover:shadow-glow transition-all duration-300 group/btn">
                    <span>Lihat Portofolio Kami</span>
                    <svg class="h-3.5 w-3.5 transition-transform duration-200 group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>
        </div>
    </div>
</section>
    <section id="keunggulan" class="relative py-28 px-6 border-t border-wire/10 overflow-hidden">
        <div class="orb absolute bottom-0 left-1/2 -translate-x-1/2 h-80 w-[36rem] rounded-full bg-wire opacity-10"></div>

        <div x-data="{ tab: 'teknologi' }" class="relative max-w-6xl mx-auto">
            <div class="max-w-2xl">
                <span class="font-mono text-xs text-wire tracking-wide">// MENGAPA WANTER SOLUTIONS</span>
                <h2 class="font-display mt-4 text-3xl sm:text-4xl font-semibold text-ink">Ditopang oleh proses, bukan janji</h2>
            </div>

            <div class="mt-10 inline-flex flex-wrap gap-2 rounded-full glass p-1.5 shadow-sm">
                <button @click="tab = 'teknologi'" :class="tab === 'teknologi' ? 'bg-wire text-white shadow-glow-sm' : 'text-slate hover:text-ink'" class="rounded-full px-5 py-2.5 font-medium text-sm transition-all duration-300">
                    Keunggulan Teknologi
                </button>
                <button @click="tab = 'proses'" :class="tab === 'proses' ? 'bg-wire text-white shadow-glow-sm' : 'text-slate hover:text-ink'" class="rounded-full px-5 py-2.5 font-medium text-sm transition-all duration-300">
                    Proses Kerja
                </button>
                <button @click="tab = 'keamanan'" :class="tab === 'keamanan' ? 'bg-wire text-white shadow-glow-sm' : 'text-slate hover:text-ink'" class="rounded-full px-5 py-2.5 font-medium text-sm transition-all duration-300">
                    Keamanan
                </button>
            </div>

            <div class="mt-10 rounded-2xl glass-strong p-8 sm:p-10 min-h-[320px] shadow-sm">

                <div x-show="tab === 'teknologi'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="grid md:grid-cols-2 gap-8">
                    <div>
                        <h3 class="font-display text-xl font-semibold text-ink">Stack modern, dipilih dengan sengaja</h3>
                        <p class="mt-3 text-sm text-slate leading-relaxed">Kami tidak mengejar tren — setiap teknologi dipilih karena terbukti stabil, terukur, dan mudah dirawat jangka panjang.</p>
                    </div>
                    <ul class="space-y-4">
                        <li class="flex gap-3">
                            <i data-lucide="cpu" class="h-5 w-5 text-wire shrink-0 mt-0.5"></i>
                            <span class="text-sm text-slate">Backend PHP native yang ringan dan mudah dirawat.</span>
                        </li>
                        <li class="flex gap-3">
                            <i data-lucide="zap" class="h-5 w-5 text-wire shrink-0 mt-0.5"></i>
                            <span class="text-sm text-slate">Frontend reaktif dengan Alpine.js, ringan tanpa build step berat.</span>
                        </li>
                        <li class="flex gap-3">
                            <i data-lucide="git-branch" class="h-5 w-5 text-wire shrink-0 mt-0.5"></i>
                            <span class="text-sm text-slate">Version control &amp; code review disiplin di setiap baris yang dikirim.</span>
                        </li>
                    </ul>
                </div>

                <div x-show="tab === 'proses'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="grid md:grid-cols-3 gap-6">
                    <div class="border-l-2 border-wire/30 pl-5">
                        <span class="font-mono text-xs text-wire">01</span>
                        <h4 class="font-display mt-2 font-semibold text-ink">Discovery</h4>
                        <p class="mt-2 text-sm text-slate leading-relaxed">Memahami sistem, target, dan batasan teknis sebelum satu baris kode ditulis.</p>
                    </div>
                    <div class="border-l-2 border-wire/30 pl-5">
                        <span class="font-mono text-xs text-wire">02</span>
                        <h4 class="font-display mt-2 font-semibold text-ink">Build &amp; Test</h4>
                        <p class="mt-2 text-sm text-slate leading-relaxed">Pengembangan iteratif dengan siklus QA otomatis di setiap commit.</p>
                    </div>
                    <div class="border-l-2 border-wire/30 pl-5">
                        <span class="font-mono text-xs text-wire">03</span>
                        <h4 class="font-display mt-2 font-semibold text-ink">Ship &amp; Guard</h4>
                        <p class="mt-2 text-sm text-slate leading-relaxed">Deploy terautomasi, dipantau, dan diaudit keamanannya secara berkala.</p>
                    </div>
                </div>

                <div x-show="tab === 'keamanan'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="grid md:grid-cols-2 gap-8">
                    <div>
                        <h3 class="font-display text-xl font-semibold text-ink">Keamanan bukan tahap akhir</h3>
                        <p class="mt-3 text-sm text-slate leading-relaxed">Kami menanamkan praktik keamanan sejak fase desain, bukan menambalnya setelah sistem berjalan.</p>
                    </div>
                    <ul class="space-y-4">
                        <li class="flex gap-3">
                            <i data-lucide="lock" class="h-5 w-5 text-wire shrink-0 mt-0.5"></i>
                            <span class="text-sm text-slate">Penetration testing berkala terhadap seluruh permukaan sistem.</span>
                        </li>
                        <li class="flex gap-3">
                            <i data-lucide="scan-eye" class="h-5 w-5 text-wire shrink-0 mt-0.5"></i>
                            <span class="text-sm text-slate">Pemantauan ancaman berkelanjutan dengan notifikasi real-time.</span>
                        </li>
                        <li class="flex gap-3">
                            <i data-lucide="file-check-2" class="h-5 w-5 text-wire shrink-0 mt-0.5"></i>
                            <span class="text-sm text-slate">Laporan audit yang jelas, beserta rekomendasi mitigasi yang bisa langsung ditindaklanjuti.</span>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </section>

    <section id="tentang" class="relative py-20 px-6 border-t border-wire/10">
        <div class="max-w-5xl mx-auto rounded-2xl glass-strong px-8 py-12 sm:px-14 sm:py-14 text-center shadow-glow">
            <h2 class="font-display text-2xl sm:text-3xl font-semibold text-ink">Siap membangun sistem yang bisa Anda percaya?</h2>
            <p class="mt-4 text-slate max-w-xl mx-auto">Diskusikan kebutuhan teknis Anda dengan tim kami — dari audit awal hingga sistem produksi yang berjalan stabil.</p>
            <a href="https://wa.me/628815181563?text=Halo%20Wanter%20Solutions,%20saya%20ingin%20konsultasi" class="mt-8 inline-flex items-center gap-2 rounded-full bg-wire px-7 py-3.5 font-semibold text-white shadow-glow-sm hover:shadow-glow hover:bg-ink transition-all duration-300">
                Jadwalkan Konsultasi
                <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
            </a>
        </div>
    </section>

    <footer id="kontak" class="relative border-t border-wire/10 px-6 pt-16 pb-8 bg-white">
        <div class="max-w-7xl mx-auto grid sm:grid-cols-2 lg:grid-cols-4 gap-10">
            <div class="lg:col-span-1">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-wire to-signal">
                        <i data-lucide="hexagon" class="h-5 w-5 text-white" stroke-width="2.5"></i>
                    </span>
                    <span class="font-display text-lg font-semibold text-ink">Wanter<span class="text-wire">Solutions</span></span>
                </div>
                <p class="mt-4 text-sm text-slate/80 leading-relaxed max-w-xs">
                    Mitra konsultasi IT untuk pengembangan web, jaminan kualitas, infrastruktur cloud, dan keamanan siber.
                </p>
            </div>

            <div>
                <h4 class="font-mono text-xs uppercase tracking-wide text-slate/50">Tautan Cepat</h4>
                <ul class="mt-4 space-y-3 text-sm text-slate">
                    <li><a href="#layanan" class="hover:text-wire transition-colors">Layanan</a></li>
                    <li><a href="#keunggulan" class="hover:text-wire transition-colors">Keunggulan</a></li>
                    <li><a href="#tentang" class="hover:text-wire transition-colors">Tentang Kami</a></li>
                    <li><a href="#kontak" class="hover:text-wire transition-colors">Kontak</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-mono text-xs uppercase tracking-wide text-slate/50">Layanan</h4>
                <ul class="mt-4 space-y-3 text-sm text-slate">
                    <li>Website Development</li>
                    <li>QA &amp; Automated Testing</li>
                    <li>DevOps &amp; Cloud Management</li>
                    <li>Cyber Security Audit</li>
                </ul>
            </div>

            <div>
                <h4 class="font-mono text-xs uppercase tracking-wide text-slate/50">Hubungi Kami</h4>
                <ul class="mt-4 space-y-3 text-sm text-slate">
                    <li>
                        <a href="https://wa.me/628815181563?text=Halo%20Wanter%20Solutions,%20saya%20ingin%20konsultasi" target="_blank" rel="noopener" class="flex items-center gap-2 hover:text-wire transition-colors">
                            <i data-lucide="message-circle" class="h-4 w-4"></i> WhatsApp Bisnis
                        </a>
                    </li>
                    <li>
                        <a href="mailto:hello@wantersolutions.id" class="flex items-center gap-2 hover:text-wire transition-colors">
                            <i data-lucide="mail" class="h-4 w-4"></i> hello@wantersolutions.com
                        </a>
                    </li>
                    <li class="flex items-center gap-2 text-slate/70">
                        <i data-lucide="map-pin" class="h-4 w-4"></i> Jakarta, Indonesia
                    </li>
                </ul>
            </div>
        </div>

        <div class="max-w-7xl mx-auto mt-14 pt-6 border-t border-wire/10 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="font-mono text-xs text-slate/50">© <span id="yr"></span> PT ONEKSPOR MUDA SEJAHTERA . Seluruh hak cipta dilindungi.</p>
            <div class="flex items-center gap-2 font-mono text-xs text-slate/50">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 pulse-dot"></span>
                Semua sistem berjalan normal
            </div>
        </div>
    </footer>
<!-- FLOATING WHATSAPP BUTTON (LOWER RIGHT) -->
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
    <script src="index.js"></script>
    <script>
  lucide.createIcons();
</script>
</body>
</html>