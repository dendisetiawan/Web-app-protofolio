// Isi untuk file index.js

// Konfigurasi Tailwind CSS
tailwind.config = {
    theme: {
        extend: {
            colors: {
                ink: '#0a1120',
                paper: '#f7fafc',
                wire: '#0284c7',
                signal: '#38bdf8',
                slate: '#3b4a63',
            },
            fontFamily: {
                display: ['"Space Grotesk"', 'sans-serif'],
                body: ['"Inter"', 'sans-serif'],
                mono: ['"JetBrains Mono"', 'monospace'],
            },
            boxShadow: {
                glow: '0 12px 40px -8px rgba(2,132,199,0.25)',
                'glow-sm': '0 6px 20px -6px rgba(2,132,199,0.3)',
            },
        },
    },
};

// Inisialisasi Google Translate
function googleTranslateElementInit() {
    new google.translate.TranslateElement({
        pageLanguage: 'id',
        autoDisplay: false
    }, 'google_translate_element');
}

// Fungsi ganti bahasa dengan Cookie + Auto Refresh
function changeLanguage(langCode) {
    // Tentukan domain untuk cookie agar berlaku di seluruh halaman
    const domain = window.location.hostname;
    
    if (langCode === 'id') {
        // Jika kembali ke Indonesia (bahasa asli), hapus cookie googtrans
        document.cookie = "googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/; domain=" + domain;
        document.cookie = "googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
    } else {
        // Set cookie translate ke bahasa tujuan (contoh: /id/en atau /id/ar)
        document.cookie = "googtrans=/id/" + langCode + "; path=/; domain=" + domain;
        document.cookie = "googtrans=/id/" + langCode + "; path=/;";
    }

    // Reload halaman untuk menerapkan perubahan bahasa
    window.location.reload();
}

// Highlight tombol bahasa yang sedang aktif berdasarkan cookie
document.addEventListener('DOMContentLoaded', function () {
    const cookies = document.cookie.split(';');
    let currentLang = 'id'; // default bahasa Indonesia

    for (let i = 0; i < cookies.length; i++) {
        let c = cookies[i].trim();
        if (c.indexOf('googtrans=') === 0) {
            const val = c.substring('googtrans='.length, c.length);
            const lang = val.split('/')[2];
            if (lang) currentLang = lang;
        }
    }

    // Beri warna khusus pada tombol bahasa yang aktif
    const activeBtn = document.getElementById('lang-' + currentLang);
    if (activeBtn) {
        activeBtn.classList.add('text-wire', 'font-bold');
    }
});// SCRIPT PEMBASMI BANNER GOOGLE TRANSLATE
const hideGoogleTranslateBanner = () => {
    // 1. Paksa top body tetap 0px
    document.body.style.top = '0px';
    document.body.style.position = 'static';

    // 2. Cari iframe banner dan hapus dari DOM
    const banners = document.querySelectorAll('.goog-te-banner-frame, iframe[id*=":1.container"], .skiptranslate');
    banners.forEach(banner => {
        if (banner.tagName === 'IFRAME') {
            banner.remove();
        }
    });
};

// Jalankan saat ada perubahan elemen di body
const observer = new MutationObserver(hideGoogleTranslateBanner);
observer.observe(document.body, { childList: true, subtree: true });

// Fallback interval
setInterval(hideGoogleTranslateBanner, 300);

function wanterConsole() {
            return {
                lines: [
                    'php artisan test --parallel',
                    'deploying wanter-app to production...',
                    'running security scan on api/*',
                    'cache warmed, queues drained',
                    'ssl certificate valid — 87 days left',
                ],
                visibleLines: [],
                testsPassed: 0,
                latency: 42,
                start() {
                    let i = 0;
                    const step = () => {
                        if (i < this.lines.length) {
                            this.visibleLines.push(this.lines[i]);
                            if (this.visibleLines.length > 4) this.visibleLines.shift();
                            i++;
                            setTimeout(step, 1600);
                        } else {
                            i = 0;
                            this.visibleLines = [];
                            setTimeout(step, 900);
                        }
                    };
                    step();

                    const countUp = setInterval(() => {
                        if (this.testsPassed < 312) {
                            this.testsPassed += Math.ceil(Math.random() * 18);
                            if (this.testsPassed > 312) this.testsPassed = 312;
                        } else {
                            clearInterval(countUp);
                        }
                    }, 120);

                    setInterval(() => {
                        this.latency = 30 + Math.floor(Math.random() * 25);
                    }, 2200);
                }
            }
        }

        document.getElementById('yr') && (document.getElementById('yr').textContent = new Date().getFullYear());

        document.addEventListener('DOMContentLoaded', () => lucide.createIcons());
        document.addEventListener('alpine:init', () => lucide.createIcons());
        window.addEventListener('load', () => lucide.createIcons());
    