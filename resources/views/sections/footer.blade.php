<footer id="site-footer" style="position:relative; overflow:hidden; margin-top:0; padding:48px 24px 24px; background:linear-gradient(180deg, transparent 0%, rgba(20,24,55,0.9) 100%);">

    {{-- Decorative blob kanan bawah saja --}}
    <div class="footer-blob" style="position:absolute; bottom:-40px; right:-40px; width:160px; height:160px; border-radius:50%; background:rgba(124,58,237,0.07); pointer-events:none;"></div>

    {{-- Blob tambahan kiri atas, lebih redup --}}
    <div class="footer-blob footer-blob-2" style="position:absolute; top:-30px; left:-30px; width:120px; height:120px; border-radius:50%; background:rgba(79,70,229,0.06); pointer-events:none;"></div>

    {{-- Partikel bintang mengambang --}}
    <div class="footer-particles" aria-hidden="true">
        <span class="fp" style="left:10%; animation-delay:0s;"></span>
        <span class="fp" style="left:25%; animation-delay:1.2s;"></span>
        <span class="fp" style="left:42%; animation-delay:2.4s;"></span>
        <span class="fp" style="left:58%; animation-delay:.6s;"></span>
        <span class="fp" style="left:73%; animation-delay:1.8s;"></span>
        <span class="fp" style="left:88%; animation-delay:3s;"></span>
    </div>

    <div style="max-width:1280px; margin:0 auto; position:relative; z-index:1;">

        {{-- Main content --}}
        <div style="display:flex; flex-direction:column; align-items:center; gap:6px; text-align:center; margin-bottom:32px;">

            {{-- Logo & Nama --}}
            <div
                class="footer-reveal"
                data-reveal
                data-delay="0"
                style="
                    display:flex;
                    align-items:center;
                    gap:12px;
                "
            >
                <div class="footer-logo-wrap">
                    <img
                        src="{{ asset('images/logo.png') }}"
                        alt="Logo Nabilla"
                        style="
                            width:42px;
                            height:42px;
                            object-fit:contain;
                            display:block;
                            position:relative;
                            z-index:1;
                        "
                    >
                </div>

                <h3
                    style="
                        font-size:18px;
                        font-weight:700;
                        color:#f1f5f9;
                        margin:0;
                        letter-spacing:-0.3px;
                    "
                >
                    Nabilla Tsani Ayasi
                </h3>
            </div>
            {{-- Tagline --}}
            <p class="footer-reveal" data-reveal data-delay="100" style="font-size:13px; color:#94a3b8; margin:0; max-width:320px; line-height:1.6;">
                Web Development  ·  UI/UX  · System Analyst 
            </p>

            {{-- Email --}}
            <a href="mailto:nabilla.tsani28@gmail.com"
               class="footer-reveal footer-email-btn"
               data-reveal
               data-delay="200"
               style="position:relative; overflow:hidden; display:inline-flex; align-items:center; gap:6px; margin-top:8px; padding:7px 16px; border-radius:20px; background:rgba(79,70,229,0.15); border:1px solid rgba(79,70,229,0.3); color:#a5b4fc; font-size:12px; font-weight:500; text-decoration:none; transition:all .2s; backdrop-filter:blur(4px);"
               onmouseover="this.style.background='rgba(79,70,229,0.25)'; this.style.borderColor='rgba(165,180,252,0.5)'; this.style.color='#c7d2fe';"
               onmouseout="this.style.background='rgba(79,70,229,0.15)'; this.style.borderColor='rgba(79,70,229,0.3)'; this.style.color='#a5b4fc';">
                <i class="fa-solid fa-envelope" style="font-size:11px;"></i>
                nabilla.tsani28@gmail.com
                <span class="footer-email-shine"></span>
            </a>
        </div>

        {{-- Divider --}}
        <div class="footer-divider footer-reveal" data-reveal data-delay="300" style="height:1px; background:linear-gradient(90deg, transparent, rgba(165,180,252,0.2), rgba(196,181,253,0.2), transparent); margin-bottom:20px;"></div>

        {{-- Bottom bar --}}
        <div class="footer-reveal" data-reveal data-delay="380" style="display:flex; align-items:center; justify-content:center; gap:6px; flex-wrap:wrap;">
            <span style="font-size:11px; color:#94a3b8;">© 2026</span>
            <span style="font-size:11px; color:#94a3b8; font-weight:600;">Nabilla Tsani Ayasi</span>
            <span style="font-size:11px; color:#94a3b8;">·</span>
            <span style="font-size:11px; color:#94a3b8;">All rights reserved</span>
        </div>

    </div>
</footer>

<style>

/* ===== Reveal umum ===== */

.footer-reveal{
    opacity:0;
    transform:translateY(20px);
    transition: opacity .6s ease, transform .6s cubic-bezier(.16,1,.3,1);
}

.footer-reveal.is-visible{
    opacity:1;
    transform:translateY(0);
}

/* ===== Divider tumbuh dari tengah ===== */

.footer-divider{
    transform:scaleX(0) translateY(0) !important;
    transform-origin:center;
    transition: opacity .6s ease, transform .7s cubic-bezier(.65,0,.35,1) !important;
}

.footer-divider.is-visible{
    transform:scaleX(1) !important;
}

/* ===== Blob melayang halus, terus-menerus ===== */

.footer-blob{
    animation: footer-blob-float 8s ease-in-out infinite;
}

.footer-blob-2{
    animation-duration:10s;
    animation-delay:1s;
}

@keyframes footer-blob-float{
    0%, 100%{ transform:translate(0,0) scale(1); }
    50%{ transform:translate(12px,-14px) scale(1.1); }
}

/* ===== Logo: glow berdenyut ===== */

.footer-logo-wrap{
    position:relative;
    display:flex;
    align-items:center;
    justify-content:center;
}

.footer-logo-wrap::before{
    content:'';
    position:absolute;
    inset:-6px;
    border-radius:50%;
    background:radial-gradient(circle, rgba(129,140,248,.35), transparent 70%);
    animation: footer-logo-pulse 2.8s ease-in-out infinite;
    z-index:0;
}

@keyframes footer-logo-pulse{
    0%, 100%{
        opacity:.4;
        transform:scale(.9);
    }
    50%{
        opacity:.9;
        transform:scale(1.15);
    }
}

/* ===== Tombol email: shine sweep berkala ===== */

.footer-email-shine{
    position:absolute;
    top:0; left:-60%;
    width:35%; height:100%;
    background:linear-gradient(120deg, transparent, rgba(255,255,255,.4), transparent);
    transform:skewX(-20deg);
    pointer-events:none;
}

.footer-email-btn.is-visible .footer-email-shine{
    animation: footer-email-shine-anim 2.8s ease-in-out .8s infinite;
}

@keyframes footer-email-shine-anim{
    0%{
        left:-60%;
    }
    30%{
        left:130%;
    }
    100%{
        left:130%;
    }
}

/* ===== Partikel bintang mengambang ===== */

.footer-particles{
    position:absolute;
    inset:0;
    pointer-events:none;
    overflow:hidden;
    z-index:0;
}

.fp{
    position:absolute;
    bottom:-10px;
    width:3px;
    height:3px;
    border-radius:50%;
    background:rgba(199,210,254,.6);
    box-shadow:0 0 6px rgba(165,180,252,.6);
    animation: footer-particle-rise 6s ease-in infinite;
}

@keyframes footer-particle-rise{
    0%{
        transform:translateY(0) scale(1);
        opacity:0;
    }
    15%{
        opacity:.8;
    }
    85%{
        opacity:.4;
    }
    100%{
        transform:translateY(-140px) scale(.4);
        opacity:0;
    }
}

</style>

<script>
(function () {

    var footer = document.getElementById('site-footer');
    if (!footer) return;

    var revealEls = footer.querySelectorAll('[data-reveal]');

    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {

            var el = entry.target;
            var delay = el.dataset.delay || 0;

            if (entry.isIntersecting) {

                clearTimeout(el._revealTimeout);
                el._revealTimeout = setTimeout(function () {
                    el.classList.add('is-visible');
                }, delay);

            } else {
                clearTimeout(el._revealTimeout);
                el.classList.remove('is-visible');
            }

        });
    }, { threshold: 0.2 });

    revealEls.forEach(function (el) { observer.observe(el); });

})();
</script>