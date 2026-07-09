<section id="organisasi" class="py-20 px-8 lg:px-20">
    <div class="max-w-7xl mx-auto">

        <div class="text-center mb-12 reveal-fade" data-reveal>
            <span class="tracking-[0.2em] uppercase text-xs font-bold" style="color:#a5b4fc;">Organization</span>
            <h2 class="text-3xl font-bold text-white mt-2">Organisasi</h2>
        </div>

        @php
        $orgs = [
            [
                'number'      => '2023',
                'name'        => 'Himpunan Mahasiswa Informatika',
                'short'       => 'HMIF · Universitas Jenderal Soedirman',
                'role'        => 'Staff Sekretaris Umum',
                'icon'        => asset('images/hmif.png'),
                'accent'      => '#3944a7',
                'blob_pos'    => 'top:-60px;left:-40px;',
                'desc'        => [
                    'Mengelola administrasi, notulensi rapat, dan pengarsipan untuk lebih dari 10 acara, serta meningkatkan kecepatan akses dokumen sebesar 40%.',
                    'Mendukung koordinasi lintas divisi (8 divisi) untuk memastikan pelaksanaan program berjalan lancar dan tepat waktu.',
                ],
                'achievements' => [
                    ['icon' => 'fa-users',       'text' => 'Division of the Month Awards'],
                ],
                'photos' => [
                    ['src' => '/images/organisasi/sertifhmif.png'],
                    ['src' => '/images/organisasi/hmif1.jpg'],
                    ['src' => '/images/organisasi/hmif2.jpg'],
                    ['src' => '/images/organisasi/hmif3.jpg'],
                    ['src' => '/images/organisasi/hmif4.jpg'],
                    ['src' => '/images/organisasi/hmif5.jpg'],
                ],
            ],
            [
                'number'      => '2024',
                'name'        => 'Generasi Baru Indonesia (GenBI)',
                'short'       => 'Organisasi Beasiswa Bank Indonesia · Purwokerto',
                'role'        => 'Kepala Departemen Penelitian dan Pengembangan Kesehatan',
                'icon'        => asset('images/genbi.png'),
                'accent'      => '#b80a64',
                'blob_pos'    => 'top:-60px;right:-40px;',
                'desc'        => [
                    'Menginisiasi dan mengoptimalkan program kesehatan berbasis data (lebih dari 5 inisiatif), sehingga meningkatkan efektivitas.',
                    'Memperluas dampak program dengan mengelola kemitraan strategis bersama 3–5 pemangku kepentingan eksternal.',
                ],
                'achievements' => [
                    ['icon' => 'fa-medal', 'text' => 'Staff of the Month Awards - November'],
                ],
                'photos' => [
                ['src' => '/images/organisasi/sertifgenbi.png'],
                    ['src' => '/images/organisasi/genbi1.jpg'],
                    ['src' => '/images/organisasi/genbi2.jpg'],
                    ['src' => '/images/organisasi/genbi3.jpg'],
                    ['src' => '/images/organisasi/genbi4.jpg'],
                    ['src' => '/images/organisasi/genbi6.jpg'],
                ],
            ],
        ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($orgs as $cardIndex => $org)
            <div class="relative overflow-hidden rounded-[22px] p-7 org-card reveal-fade" data-reveal data-delay="{{ $cardIndex * 150 }}" data-side="{{ $cardIndex % 2 === 0 ? 'left' : 'right' }}"
                 style="background:rgba(255,255,255,0.07); border:1px solid rgba(255,255,255,0.13); backdrop-filter:blur(14px);">

                {{-- Glow blob --}}
                <div class="absolute rounded-full pointer-events-none org-blob"
                     style="width:200px;height:200px; background:{{ $org['accent'] }}; filter:blur(48px); opacity:.18; {{ $org['blob_pos'] }}"></div>

                {{-- Nomor dekoratif --}}
                <div class="hidden xl:block absolute pointer-events-none select-none org-number"
                     style="font-size:50px; font-weight:800; line-height:1; opacity:.06; color:#fff; right:18px; top:30px;">
                    {{ $org['number'] }}
                </div>

                {{-- Header: Logo + Nama --}}
                <div class="relative z-10 flex items-center gap-4 mb-5">

                    {{-- Logo --}}
                    <div class="w-14 h-14 rounded-[16px] flex items-center justify-center overflow-hidden flex-shrink-0 org-logo"
                        style="background:{{ $org['accent'] }}28; border:1.5px solid {{ $org['accent'] }}45;">

                        <img src="{{ $org['icon'] }}"
                            alt="{{ $org['name'] }}"
                            class="w-full h-full object-cover">
                    </div>

                    {{-- Nama & Singkatan --}}
                    <div>
                        <p style="font-size:17px; font-weight:700; color:#f1f5f9; line-height:1.3;">
                            {{ $org['name'] }}
                        </p>

                        <div class="flex flex-wrap items-center gap-2 mt-[3px]">
                            <p style="font-size:12px; color:{{ $org['accent'] }}; font-weight:500; margin:0;">
                                {{ $org['short'] }}
                            </p>
                            <span class="xl:hidden inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-semibold"
                                  style="background:{{ $org['accent'] }}18; border:1px solid {{ $org['accent'] }}40; color:{{ $org['accent'] }};">
                                {{ $org['number'] }}
                            </span>
                        </div>
                    </div>

                </div>

                {{-- Divider gradient --}}
                <div class="relative z-10 mb-4 org-divider" style="height:1px; background:linear-gradient(90deg,{{ $org['accent'] }},transparent);"></div>

                {{-- Role pill --}}
                <div class="relative z-10 inline-flex items-center gap-2 rounded-full px-4 py-[7px] mb-4 org-role-pill"
                     style="background:{{ $org['accent'] }}18; border:1px solid {{ $org['accent'] }}40;">
                    <div class="w-5 h-5 rounded-full flex items-center justify-center"
                         style="background:{{ $org['accent'] }}35; color:#f1f5f9; font-size:9px;">
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <span style="font-size:12px; font-weight:600; color:#f1f5f9;">{{ $org['role'] }}</span>
                </div>

                {{-- Deskripsi --}}
                <ul class="relative z-10 list-disc pl-5 space-y-2 mb-5"
                    style="font-size:13px; color:#cbd5e1; line-height:1.7;">
                    @foreach($org['desc'] as $point)
                        <li>{{ $point }}</li>
                    @endforeach
                </ul>

                {{-- Achievements --}}
                <div class="relative z-10 flex flex-wrap gap-[10px]">
                    @foreach($org['achievements'] as $achIdx => $ach)
                    <div class="flex items-center gap-[7px] px-[14px] py-2 rounded-[12px] org-achievement" style="transition-delay:{{ .5 + $achIdx * .1 }}s"
                         style="background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.1);">
                        <i class="fa-solid {{ $ach['icon'] }}" style="font-size:13px; color:{{ $org['accent'] }};"></i>
                        <span style="font-size:11px; color:#e2e8f0; font-weight:500;">{{ $ach['text'] }}</span>
                    </div>
                    @endforeach
                </div>

                {{-- Photo Gallery --}}
                @if(!empty($org['photos']))
                <div class="relative z-10 mt-5 pt-4" style="border-top:1px solid rgba(255,255,255,0.07);">
                    <p class="flex items-center gap-[6px] mb-3" style="font-size:11px; color:#e2e8f0;">
                        <i class="fa-regular fa-images"></i>
                        <span>Galeri Kegiatan</span>
                    </p>
                    <div class="flex gap-2 flex-wrap">
                        @foreach($org['photos'] as $photoIndex => $photo)
                        <button
                            type="button"
                            onclick="openLightbox({{ $cardIndex }}, {{ $photoIndex }})"
                            class="org-photo-thumb"
                            style="width:64px; height:52px; border-radius:10px; overflow:hidden; border:1.5px solid {{ $org['accent'] }}50; flex-shrink:0; cursor:pointer; background:rgba(255,255,255,0.06); padding:0; transition:transform .15s, box-shadow .15s, opacity .4s, scale .4s; transition-delay:{{ .6 + $photoIndex * .05 }}s"
                            onmouseover="this.style.transform='scale(1.08)';this.style.boxShadow='0 0 0 2px {{ $org['accent'] }}80';"
                            onmouseout="this.style.transform='scale(1)';this.style.boxShadow='none';"
                        >
                            <img
                                src="{{ $photo['src'] }}"
                                style="width:100%; height:100%; object-fit:cover; display:block;"
                                onerror="lbThumbFallback(this)"
                            >
                        </button>
                        @endforeach
                    </div>
                </div>
                @endif

            </div>
            @endforeach
        </div>

    </div>
</section>


{{-- =========================================================
     LIGHTBOX MODAL — letakkan di luar loop, sebelum </body>
     ========================================================= --}}
<div
        id="org-lightbox"
        onclick="if(event.target===this) closeLightbox()"
        style="
            display:none;
            position:fixed;
            inset:0;
            z-index:9999;
            background:rgba(0,0,0,0.55);
           backdrop-filter:blur(8px);
            -webkit-backdrop-filter:blur(12px);
            align-items:center;
            justify-content:center;
        "
        role="dialog"
        aria-modal="true"
        aria-label="Lightbox foto kegiatan"
    >
    <div style="position:relative; width:min(580px,92vw); display:flex; flex-direction:column; align-items:center; gap:16px;">

        {{-- Tombol tutup --}}
        <button
            onclick="closeLightbox()"
            style="position:absolute; top:-14px; right:-14px; z-index:3; width:34px; height:34px; border-radius:50%; background:rgba(0,0,0,0.8); border:1px solid rgba(255,255,255,0.25); color:#fff; font-size:18px; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:background .15s;"
            onmouseover="this.style.background='rgba(255,255,255,0.22)'"
            onmouseout="this.style.background='rgba(255,255,255,0.12)'"
            aria-label="Tutup"
        >&#x2715;</button>

        {{-- Foto utama --}}
        <div style="position:relative; width:100%; border-radius:18px; overflow:hidden; background:transparent; min-height:240px; display:flex; align-items:center; justify-content:center;">

            <button id="lb-prev" onclick="lbNavigate(-1)" aria-label="Foto sebelumnya"
                style="position:absolute; left:12px; top:50%; transform:translateY(-50%); z-index:2; width:44px; height:44px; border-radius:50%; background:rgba(0,0,0,0.55); border:1px solid rgba(255,255,255,0.18); color:#fff; font-size:22px; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:background .15s;"
                onmouseover="this.style.background='rgba(0,0,0,0.8)'"
                onmouseout="this.style.background='rgba(0,0,0,0.55)'"
            >&#8592;</button>

            <img id="lb-img" src="" alt=""
                style="width:100%; max-height:420px; object-fit:contain; display:block;"
                onerror="this.style.display='none'; document.getElementById('lb-fallback').style.display='flex';"
            >
            <div id="lb-fallback" style="display:none; font-size:80px; padding:60px 0;">&#128247;</div>

            <button id="lb-next" onclick="lbNavigate(1)" aria-label="Foto berikutnya"
                style="position:absolute; right:12px; top:50%; transform:translateY(-50%); z-index:2; width:44px; height:44px; border-radius:50%; background:rgba(0,0,0,0.55); border:1px solid rgba(255,255,255,0.18); color:#fff; font-size:22px; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:background .15s;"
                onmouseover="this.style.background='rgba(0,0,0,0.8)'"
                onmouseout="this.style.background='rgba(0,0,0,0.55)'"
            >&#8594;</button>

        </div>

        {{-- Caption & counter --}}
        <div style="text-align:center;">
            <p id="lb-counter" style="font-size:12px; color:#e2e8f0;"></p>
        </div>

        {{-- Strip thumbnail navigasi --}}
        <div id="lb-strip" style="display:flex; gap:8px; justify-content:center; flex-wrap:wrap;"></div>

    </div>
</div>

<style>

/* ===== Fade sederhana (heading) ===== */

.reveal-fade{
    opacity:0;
    transform:translateY(30px);
    transition: opacity .7s ease, transform .7s cubic-bezier(.16,1,.3,1);
}

.reveal-fade.is-visible{
    opacity:1;
    transform:translateY(0);
}

/* ===== Card slide-in bergantian kiri/kanan ===== */

.org-card[data-side="left"]{
    transform:translateX(-50px);
}

.org-card[data-side="right"]{
    transform:translateX(50px);
}

.org-card.is-visible{
    transform:translateX(0) !important;
}

.org-card:hover{
    transform:translateY(-5px) !important;
    border-color:rgba(255,255,255,0.28) !important;
    transition: transform .3s ease, border-color .3s ease;
}

/* ===== Blob melayang halus, terus-menerus ===== */

.org-blob{
    animation: blob-float 6s ease-in-out infinite;
}

@keyframes blob-float{
    0%, 100%{ transform:translate(0,0) scale(1); }
    50%{ transform:translate(10px,-10px) scale(1.08); }
}

/* ===== Angka dekoratif fade-in besar ===== */

.org-number{
    opacity:0;
    transform:scale(.7);
    transition: opacity .8s ease, transform .8s cubic-bezier(.34,1.56,.64,1);
    transition-delay:.15s;
}

.org-card.is-visible .org-number{
    opacity:.06;
    transform:scale(1);
}

/* ===== Logo pop ===== */

.org-logo{
    transform:scale(.5) rotate(-15deg);
    opacity:0;
    transition: transform .55s cubic-bezier(.34,1.56,.64,1), opacity .4s ease;
    transition-delay:.2s;
}

.org-card.is-visible .org-logo{
    transform:scale(1) rotate(0deg);
    opacity:1;
}

/* ===== Divider tumbuh dari kiri ===== */

.org-divider{
    transform:scaleX(0);
    transform-origin:left;
    transition: transform .7s cubic-bezier(.65,0,.35,1);
    transition-delay:.3s;
}

.org-card.is-visible .org-divider{
    transform:scaleX(1);
}

/* ===== Role pill pop-bounce ===== */

.org-role-pill{
    opacity:0;
    transform:scale(.7) translateY(10px);
    transition: opacity .5s ease, transform .5s cubic-bezier(.34,1.56,.64,1);
    transition-delay:.4s;
}

.org-card.is-visible .org-role-pill{
    opacity:1;
    transform:scale(1) translateY(0);
}

/* ===== Achievement badge stagger ===== */

.org-achievement{
    opacity:0;
    transform:translateY(14px);
    transition: opacity .5s ease, transform .5s cubic-bezier(.16,1,.3,1);
}

.org-card.is-visible .org-achievement{
    opacity:1;
    transform:translateY(0);
}

/* ===== Photo gallery thumb stagger pop ===== */

.org-photo-thumb{
    opacity:0;
    transform:scale(.7);
}

.org-card.is-visible .org-photo-thumb{
    opacity:1;
    transform:scale(1);
}

@media (min-width: 768px) {
    .org-card {
        font-size: 1.5rem; /* larger base text */
    }
    .org-card p {
        font-size: 20px;
    }
    .org-card span {
        font-size: 19px;
    }
    .org-card .text-3xl {
        font-size: 3.2rem;
    }
    .org-card .text-xs {
        font-size: 16px;
    }
}
    .org-card {
        font-size: 1.3rem; /* slightly larger base text */
    }
    .org-card p {
        font-size: 18px;
    }
    .org-card span {
        font-size: 17px;
    }
    .org-card .text-3xl {
        font-size: 3rem;
    }
    .org-card .text-xs {
        font-size: 15px;
    }
}
    
        font-size: 1.2rem; /* slightly larger base text */
    }
    .org-card p {
        font-size: 17px;
    }
    .org-card span {
        font-size: 16px;
    }
    .org-card .text-3xl {
        font-size: 2.8rem;
    }
    .org-card .text-xs {
        font-size: 14px;
    }
}
    .org-card {
        font-size: 1.1rem; /* increase base text size slightly */
    }
    .org-card p {
        font-size: 16px;
    }
    .org-card span {
        font-size: 15px;
    }
    .org-card .text-3xl {
        font-size: 2.6rem;
    }
    .org-card .text-xs {
        font-size: 13px;
    }
}
    .org-card {
        font-size: 1rem; /* increase base text size */
    }
    .org-card p {
        font-size: 15px;
    }
    .org-card span {
        font-size: 14px;
    }
    .org-card .text-3xl {
        font-size: 2.5rem;
    }
    .org-card .text-xs {
        font-size: 12px;
    }
}
</style>

<script>
    // Fallback thumbnail jika gambar gagal load
    function lbThumbFallback(el) {
        var parent = el.parentElement;
        el.style.display = 'none';
        var fb = document.createElement('div');
        fb.style.cssText = 'width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:18px;color:#64748b;';
        fb.textContent = String.fromCodePoint(128247);
        parent.appendChild(fb);
    }

    // Data foto dari PHP
    @php
        $lbData = array_map(function($org) {
            return [
                'accent' => $org['accent'],
                'photos' => $org['photos'],
            ];
        }, $orgs);
    @endphp
    var lbData = @json($lbData);

    var lbCard = 0;
    var lbIdx  = 0;

    function openLightbox(cardIndex, photoIndex) {
        lbCard = cardIndex;
        lbIdx  = photoIndex;
        renderLightbox();
        var lb = document.getElementById('org-lightbox');
        lb.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        document.getElementById('org-lightbox').style.display = 'none';
        document.body.style.overflow = '';
    }

    function lbNavigate(dir) {
        var total = lbData[lbCard].photos.length;
        lbIdx = (lbIdx + dir + total) % total;
        renderLightbox();
    }

    function renderLightbox() {
        var org   = lbData[lbCard];
        var photo = org.photos[lbIdx];
        var total = org.photos.length;

        // Gambar utama
        var img      = document.getElementById('lb-img');
        var fallback = document.getElementById('lb-fallback');
        img.src              = photo.src;
        img.style.display    = 'block';
        fallback.style.display = 'none';

        // Caption & counter
        document.getElementById('lb-counter').textContent = (lbIdx + 1) + ' dari ' + total + ' foto';

        // Sembunyikan panah jika hanya 1 foto
        document.getElementById('lb-prev').style.opacity = total > 1 ? '1' : '0';
        document.getElementById('lb-next').style.opacity = total > 1 ? '1' : '0';

        // Strip thumbnail
        var strip = document.getElementById('lb-strip');
        strip.innerHTML = '';
        org.photos.forEach(function(ph, i) {
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.style.cssText =
                'width:54px;height:44px;border-radius:8px;overflow:hidden;cursor:pointer;padding:0;' +
                'border:2px solid ' + (i === lbIdx ? org.accent : 'transparent') + ';' +
                'transition:border-color .15s,transform .12s;flex-shrink:0;background:rgba(255,255,255,0.06);';

            var img2 = document.createElement('img');
            img2.src = ph.src;
            img2.style.cssText = 'width:100%;height:100%;object-fit:cover;display:block;';
            img2.onerror = function() { lbThumbFallback(this); };

            btn.appendChild(img2);
            btn.addEventListener('click', function() { lbIdx = i; renderLightbox(); });
            strip.appendChild(btn);
        });
    }

    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (document.getElementById('org-lightbox').style.display !== 'flex') return;
        if (e.key === 'Escape')     closeLightbox();
        if (e.key === 'ArrowLeft')  lbNavigate(-1);
        if (e.key === 'ArrowRight') lbNavigate(1);
    });

    // ================= ANIMASI SCROLL (REPEATABLE) =================
    (function () {

        var section = document.getElementById('organisasi');
        if (!section) return;

        var revealEls = section.querySelectorAll('.reveal-fade');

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
        }, { threshold: 0.15 });

        revealEls.forEach(function (el) { observer.observe(el); });

    })();
</script>