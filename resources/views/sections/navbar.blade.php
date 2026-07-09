<style>
/* ================= CSS UTAMA & DROPDOWN PC ================= */
.nav-dropdown {
    position: relative;
    display: flex;
    align-items: center;
}

.nav-dropdown-toggle {
    display: flex !important;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 6px 13px;
    border-radius: 50px;
    font-size: 12px;
    font-weight: 500;
    color: #cbd5e1;
    text-decoration: none;
    white-space: nowrap;
    transition: .25s;
}

.nav-dropdown-toggle i {
    font-size: 9px;
    transition: .25s;
    line-height: 1;
}

.nav-dropdown:hover .nav-dropdown-toggle i {
    transform: rotate(180deg);
}

.dropdown-menu {
    position: absolute;
    top: 40px;
    left: 50%;
    transform: translateX(-50%) translateY(10px);
    min-width: 220px;
    background: rgba(17, 20, 45, 0.96);
    border: 1px solid rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    border-radius: 14px;
    padding: 8px;
    display: flex;
    flex-direction: column;
    gap: 3px;
    opacity: 0;
    visibility: hidden;
    transition: .25s cubic-bezier(0.25, 0.8, 0.25, 1);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
}

.nav-dropdown:hover .dropdown-menu {
    opacity: 1;
    visibility: visible;
    transform: translateX(-50%) translateY(0);
}

.dropdown-menu a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px 12px;
    color: #cbd5e1;
    text-decoration: none;
    font-size: 11px;
    border-radius: 10px;
    transition: .2s;
}

.dropdown-menu a:hover {
    background: rgba(99, 102, 241, 0.2);
    color: #fff;
}

.dropdown-menu i {
    width: 16px;
    color: #818cf8;
    font-size: 12px;
}

/* ================= UTILITY & HOVER BEHAVIOR ================= */
html { scroll-behavior: smooth; }
.nav-link { transition: all 0.25s ease; }
.nav-link:hover { background: rgba(255, 255, 255, 0.08) !important; color: #f1f5f9 !important; }
.nav-link.active { background: rgba(79, 70, 229, 0.3) !important; color: #a5b4fc !important; border: 1px solid rgba(99, 102, 241, 0.2); }

.nav-link-mob { transition: background 0.2s, color 0.2s; }
.nav-link-mob:hover { background: rgba(255, 255, 255, 0.06) !important; color: #f1f5f9 !important; }
.nav-link-mob.active { background: rgba(79, 70, 229, 0.2) !important; color: #a5b4fc !important; font-weight: 600; }

/* Submenu Khusus Mobile agar terlihat rapi berurutan */
.mobile-submenu {
    padding-left: 20px !important;
    font-size: 12px !important;
    opacity: 0.9;
    border-left: 1px dashed rgba(165, 180, 252, 0.2);
    margin-left: 24px;
    border-radius: 0 8px 8px 0 !important;
}

/* ================= MEDIA RESPONSIVE BREAKPOINTS ================= */
/* Kategori Laptop Menengah ke Bawah & Tablet Besar */
@media (max-width: 1140px) {
    .nav-link, .nav-dropdown-toggle {
        padding: 5px 9px !important;
        font-size: 11px !important;
    }
    #nav-pill {
        padding: 4px 12px !important;
    }
}

/* Batas Masuk ke Tampilan Mobile / Tablet Kecil (Cocok untuk layout portrait) */
@media (max-width: 920px) {
    #nav-links-container { display: none !important; }
    #nav-hamburger { display: flex !important; }
    #main-nav { padding: 12px 16px !important; }
}
</style>

{{-- ================= NAVBAR COMPONENT ================= --}}
<nav id="main-nav" style="position: fixed; top: 0; left: 0; right: 0; z-index: 1000; padding: 16px 24px; transition: all .3s ease;">

    <div id="nav-pill" style="
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 4px;
        background: transparent;
        border: 1px solid transparent;
        border-radius: 50px;
        padding: 6px 20px;
        box-shadow: none;
        max-w: 1280px;
        margin: 0 auto;
        width: 100%;
        transition: all .3s ease;
    ">
        {{-- Brand / Logo Kiri --}}
        <a href="{{ route('home') }}" style="text-decoration: none; flex-shrink: 0; display: flex; align-items: center;">
            <img src="{{ asset('images/logo.png') }}"
                 alt="Logo Nabilla"
                 style="height: 38px; width: auto; display: block; transition: height .3s;">
        </a>

        {{-- Links Tengah (Otomatis Sembunyi di Mobile/Tab via CSS Atas) --}}
        <div id="nav-links-container" style="display: flex; align-items: center; gap: 4px;">
            <a href="{{ route('home') }}#beranda"    class="nav-link" style="padding: 6px 13px; border-radius: 50px; font-size: 12px; font-weight: 500; color: #cbd5e1; text-decoration: none; white-space: nowrap;">Beranda</a>
            <a href="{{ route('home') }}#pendidikan" class="nav-link" style="padding: 6px 13px; border-radius: 50px; font-size: 12px; font-weight: 500; color: #cbd5e1; text-decoration: none; white-space: nowrap;">Pendidikan</a>
            <a href="{{ route('home') }}#keahlian"   class="nav-link" style="padding: 6px 13px; border-radius: 50px; font-size: 12px; font-weight: 500; color: #cbd5e1; text-decoration: none; white-space: nowrap;">Keahlian</a>
            <a href="{{ route('home') }}#magang"     class="nav-link" style="padding: 6px 13px; border-radius: 50px; font-size: 12px; font-weight: 500; color: #cbd5e1; text-decoration: none; white-space: nowrap;">Magang</a>
            <a href="{{ route('home') }}#teknis"     class="nav-link" style="padding: 6px 13px; border-radius: 50px; font-size: 12px; font-weight: 500; color: #cbd5e1; text-decoration: none; white-space: nowrap;">Teknis</a>
            <a href="{{ route('home') }}#organisasi" class="nav-link" style="padding: 6px 13px; border-radius: 50px; font-size: 12px; font-weight: 500; color: #cbd5e1; text-decoration: none; white-space: nowrap;">Organisasi</a>

            {{-- Dropdown Menu Projects --}}
            <div class="nav-dropdown">
                <a href="{{ route('home') }}#projects" class="nav-link nav-dropdown-toggle">
                    <span>Projects</span>
                    <i class="fa-solid fa-chevron-down"></i>
                </a>
                <div class="dropdown-menu">
                    <a href="{{ route('sections.web') }}">
                        <i class="fa-solid fa-code"></i>
                        Web and Mobile Development
                    </a>
                    <a href="{{ route('sections.ui') }}">
                        <i class="fa-solid fa-pen-ruler"></i>
                        UI/UX dan Desain Grafis
                    </a>
                    <a href="{{ route('sections.data') }}">
                        <i class="fa-solid fa-database"></i>
                        Sistem dan Data
                    </a>
                </div>
            </div>

            <a href="{{ route('home') }}#sertifikat" class="nav-link" style="padding: 6px 13px; border-radius: 50px; font-size: 12px; font-weight: 500; color: #cbd5e1; text-decoration: none; white-space: nowrap;">Sertifikat</a>
        </div>

        {{-- Hamburger Kanan (Muncul Otomatis Saat Layar < 920px) --}}
        <button id="nav-hamburger" onclick="toggleMobileNav()" style="display: none; width: 36px; height: 36px; border-radius: 50px; border: 1px solid rgba(255,255,255,0.12); background: rgba(255,255,255,0.06); cursor: pointer; align-items: center; justify-content: center; flex-direction: column; gap: 4px; padding: 0; flex-shrink: 0; transition: .2s;">
            <span style="width: 16px; height: 1.5px; background: #a5b4fc; border-radius: 2px; display: block;"></span>
            <span style="width: 16px; height: 1.5px; background: #a5b4fc; border-radius: 2px; display: block;"></span>
            <span style="width: 16px; height: 1.5px; background: #a5b4fc; border-radius: 2px; display: block;"></span>
        </button>
    </div>

    {{-- Menu Dropdown Mobile Dinamis --}}
    <div id="nav-mobile" style="display: none; margin-top: 10px; max-width: 1280px; margin-left: auto; margin-right: auto; padding: 0 4px;">
        <div style="background: rgba(16, 18, 41, 0.95); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.08); border-radius: 18px; padding: 8px; display: flex; flex-direction: column; gap: 3px; box-shadow: 0 15px 35px rgba(0,0,0,0.4);">
            <a href="{{ route('home') }}#beranda"    class="nav-link-mob" onclick="toggleMobileNav()" style="padding: 10px 16px; border-radius: 12px; font-size: 13px; font-weight: 500; color: #cbd5e1; text-decoration: none; display: block;">Beranda</a>
            <a href="{{ route('home') }}#pendidikan" class="nav-link-mob" onclick="toggleMobileNav()" style="padding: 10px 16px; border-radius: 12px; font-size: 13px; font-weight: 500; color: #cbd5e1; text-decoration: none; display: block;">Pendidikan</a>
            <a href="{{ route('home') }}#keahlian"   class="nav-link-mob" onclick="toggleMobileNav()" style="padding: 10px 16px; border-radius: 12px; font-size: 13px; font-weight: 500; color: #cbd5e1; text-decoration: none; display: block;">Keahlian</a>
            <a href="{{ route('home') }}#magang"     class="nav-link-mob" onclick="toggleMobileNav()" style="padding: 10px 16px; border-radius: 12px; font-size: 13px; font-weight: 500; color: #cbd5e1; text-decoration: none; display: block;">Magang</a>
            <a href="{{ route('home') }}#teknis"     class="nav-link-mob" onclick="toggleMobileNav()" style="padding: 10px 16px; border-radius: 12px; font-size: 13px; font-weight: 500; color: #cbd5e1; text-decoration: none; display: block;">Teknis</a>
            <a href="{{ route('home') }}#organisasi" class="nav-link-mob" onclick="toggleMobileNav()" style="padding: 10px 16px; border-radius: 12px; font-size: 13px; font-weight: 500; color: #cbd5e1; text-decoration: none; display: block;">Organisasi</a>
            
            <div style="padding: 8px 16px 4px 16px; font-size: 11px; font-weight: bold; color: #6366f1; text-transform: uppercase; letter-spacing: 0.05em;">Projects</div>
            <a href="{{ route('sections.web') }}"    class="nav-link-mob mobile-submenu" onclick="toggleMobileNav()" style="padding: 8px 16px; border-radius: 8px; color: #cbd5e1; text-decoration: none; display: block;">Web & Mobile Development</a>
            <a href="{{ route('sections.ui') }}"     class="nav-link-mob mobile-submenu" onclick="toggleMobileNav()" style="padding: 8px 16px; border-radius: 8px; color: #cbd5e1; text-decoration: none; display: block;">UI/UX & Graphic Design</a>
            <a href="{{ route('sections.data') }}"    class="nav-link-mob mobile-submenu" onclick="toggleMobileNav()" style="padding: 8px 16px; border-radius: 8px; color: #cbd5e1; text-decoration: none; display: block;">System & Data Science</a>
            
            <a href="{{ route('home') }}#sertifikat" class="nav-link-mob" onclick="toggleMobileNav()" style="padding: 10px 16px; border-radius: 12px; font-size: 13px; font-weight: 500; color: #cbd5e1; text-decoration: none; display: block; margin-top: 4px;">Sertifikat</a>
        </div>
    </div>

</nav>

{{-- ================= JAVASCRIPT RE-OPTIMIZED ================= --}}
<script>
    var nav     = document.getElementById('main-nav');
    var navPill = document.getElementById('nav-pill');
    var navLogo = nav.querySelector('img');

    window.addEventListener('scroll', function() {
        if (window.scrollY > 20) {
            nav.style.padding            = '8px 24px';
            navPill.style.background     = 'rgba(17, 20, 45, 0.4)';
            navPill.style.borderColor    = 'rgba(255, 255, 255, 0.08)';
            navPill.style.boxShadow      = '0 8px 30px rgba(0,0,0,0.2)';
            navPill.style.backdropFilter = 'blur(16px)';
            navPill.style.webkitBackdropFilter = 'blur(16px)';
            navLogo.style.height         = '34px';
        } else {
            nav.style.padding            = '16px 24px';
            navPill.style.background     = 'transparent';
            navPill.style.borderColor    = 'transparent';
            navPill.style.boxShadow      = 'none';
            navPill.style.backdropFilter = 'none';
            navPill.style.webkitBackdropFilter = 'none';
            navLogo.style.height         = '38px';
        }
    });

    function toggleMobileNav() {
        var mob = document.getElementById('nav-mobile');
        var hamburger = document.getElementById('nav-hamburger');
        
        if(mob.style.display === 'block') {
            mob.style.display = 'none';
            hamburger.style.background = 'rgba(255,255,255,0.06)';
        } else {
            mob.style.display = 'block';
            hamburger.style.background = 'rgba(99, 102, 241, 0.2)';
        }
    }

    /* Deteksi Active Link Halaman Utama */
    var sections = ['beranda','pendidikan','keahlian','magang','teknis','organisasi','sertifikat'];
    window.addEventListener('scroll', function() {
        var scrollY = window.scrollY + 100;
        sections.forEach(function(id) {
            var el = document.getElementById(id);
            if (!el) return;
            if (el.offsetTop <= scrollY && el.offsetTop + el.offsetHeight > scrollY) {
                document.querySelectorAll('.nav-link, .nav-link-mob').forEach(function(a) {
                    a.classList.remove('active');
                    if (a.getAttribute('href') && a.getAttribute('href').endsWith('#' + id)) {
                        a.classList.add('active');
                    }
                });
            }
        });
    });

    /* Deteksi Halaman Sub-Menu (Non-Anchor) */
    (function() {
        var path = window.location.pathname;
        document.querySelectorAll('.nav-link, .nav-link-mob, .dropdown-menu a').forEach(function(a) {
            var href = a.getAttribute('href') || '';
            if (href && !href.includes('#') && path === new URL(href, window.location.origin).pathname) {
                a.classList.add('active');
                // Jika merupakan anak dari dropdown, sorot induknya juga
                var parentDropdown = a.closest('.nav-dropdown');
                if(parentDropdown){
                    parentDropdown.querySelector('.nav-dropdown-toggle').classList.add('active');
                }
            }
        });
    })();
</script>