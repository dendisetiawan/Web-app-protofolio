// 1. Inisialisasi Google Translate Widget
function googleTranslateElementInit() {
    new google.translate.TranslateElement({
        pageLanguage: 'id',
        includedLanguages: 'id,en,ar',
        layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
        autoDisplay: false
    }, 'google_translate_element');

    // Menerapkan bahasa tersimpan setelah widget siap
    applySavedLanguage();
}

// 2. Membaca cookie & atur dropdown saat halaman dibuka
function applySavedLanguage() {
    var match = document.cookie.match(/googtrans=\/id\/([a-z]+)/);
    var savedLang = match ? match[1] : 'id';

    updateActiveLangBtn(savedLang);

    // Gunakan interval untuk memastikan dropdown '.goog-te-combo' sudah dirender oleh Google
    var checkExist = setInterval(function() {
        var selectElem = document.querySelector('.goog-te-combo');
        if (selectElem) {
            clearInterval(checkExist);
            if (selectElem.value !== savedLang) {
                selectElem.value = savedLang;
                selectElem.dispatchEvent(new Event('change'));
            }
        }
    }, 100);
}

// 3. Fungsi saat tombol (ID | EN | AR) diklik
function changeLanguage(langCode) {
    var langPath = (langCode === 'id') ? '/id/id' : '/id/' + langCode;
    
    // Set Cookie untuk Domain & Subdomain (Sangat penting untuk localhost)
    var domain = window.location.hostname;
    document.cookie = "googtrans=" + langPath + "; path=/;";
    document.cookie = "googtrans=" + langPath + "; path=/; domain=" + domain + ";";

    updateActiveLangBtn(langCode);

    var selectElem = document.querySelector('.goog-te-combo');
    if (selectElem) {
        selectElem.value = langCode;
        selectElem.dispatchEvent(new Event('change'));
    } else {
        // Jika widget belum sempat termuat, reload halaman untuk memicu cookie baru
        window.location.reload();
    }
}

// Helper untuk mengatur style tombol aktif (ID, EN, AR)
function updateActiveLangBtn(langCode) {
    var buttons = document.querySelectorAll('.lang-btn');
    buttons.forEach(function(btn) {
        btn.classList.remove('bg-wire', 'text-white', 'shadow-sm');
        btn.classList.add('text-slate');
    });

    var activeBtn = document.getElementById('lang-' + langCode);
    if (activeBtn) {
        activeBtn.classList.remove('text-slate');
        activeBtn.classList.add('bg-wire', 'text-white', 'shadow-sm');
    }
}

// 4. Mouse Spotlight
const spotlight = document.getElementById('mouse-spotlight');
if (spotlight) {
    document.addEventListener('mousemove', (e) => {
        const x = e.clientX;
        const y = e.clientY;
        spotlight.style.background = `radial-gradient(600px circle at ${x}px ${y}px, rgba(2, 132, 199, 0.12), transparent 80%)`;
    });
}

// 5. Filter Portfolio
document.addEventListener('DOMContentLoaded', function () {
    const filterButtons = document.querySelectorAll('#portfolio-filters .filter-btn');
    const portfolioItems = document.querySelectorAll('.portfolio-item');

    const activeClasses = ['bg-wire', 'text-white', 'shadow-glow-sm'];
    const inactiveClasses = ['bg-white/80', 'backdrop-blur-md', 'border', 'border-slate/15', 'text-slate'];

    filterButtons.forEach(button => {
        button.addEventListener('click', function () {
            const filterValue = this.getAttribute('data-filter');

            portfolioItems.forEach(item => {
                const itemCategory = item.getAttribute('data-category') || item.getAttribute('data-filter');

                if (filterValue === 'all' || itemCategory === filterValue) {
                    item.classList.remove('hidden');
                    item.style.display = 'flex';
                } else {
                    item.classList.add('hidden');
                    item.style.display = 'none';
                }
            });

            filterButtons.forEach(btn => {
                btn.classList.remove(...activeClasses);
                btn.classList.add(...inactiveClasses);
            });

            this.classList.remove(...inactiveClasses);
            this.classList.add(...activeClasses);
        });
    });
});