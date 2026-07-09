<section id="teknis" class="py-20 px-8 lg:px-20">
    <div class="max-w-7xl mx-auto">

        <div class="text-center mb-12 reveal-fade" data-reveal>
            <span class="text-indigo-300 tracking-[0.2em] uppercase text-xs font-bold">Technical Experience</span>
            <h2 class="text-3xl font-bold text-white mt-2">Asisten Praktikum</h2>
        </div>

        @php
        $experiences = [
            [
                'course'      => 'Algorithm and Programming Practicum',
                'code'        => 'IF21103 · Semester Ganjil 2023/2024',
                'position'    => 'Staff Asisten',
                'desc'        => 'Membimbing mahasiswa dalam memahami konsep dasar algoritma, pemrograman, dan penyelesaian masalah melalui praktikum.',
                'icon'        => 'fa-code',
                'accent'      => '#818cf8',
                'grad'        => 'linear-gradient(90deg,#818cf8,#a78bfa)',
                'is_coord'    => false,
                'certificates' => [
                                    [
                                        'src' => '/images/assistant/alpro.png',
                                        'caption' => 'Sertifikat Asisten — Algorithm and Programming 2023/2024',
                                    ],
                                ],
            ],
            [
                'course'      => 'Data Structures Practicum',
                'code'        => 'IF21203 · Semester Genap 2023/2024',
                'position'    => 'Staff Asisten',
                'desc'        => 'Membimbing mahasiswa dalam mempelajari implementasi struktur data, algoritma, dan penerapannya dalam pemrograman.',
                'icon'        => 'fa-diagram-project',
                'accent'      => '#a78bfa',
                'grad'        => 'linear-gradient(90deg,#a78bfa,#c084fc)',
                'is_coord'    => false,
                'certificates' => [
                                    [
                                        'src' => '/images/assistant/strukdat1.png',
                                        'caption' => 'Sertifikat Asisten — Data Structures 2023/2024',
                                    ],
                                ],
            ],
            [
                'course'      => 'Basic Programming Practicum',
                'code'        => 'IF3105 · Semester Ganjil 2024/2025',
                'position'    => 'Koordinator Asisten',
                'desc'        => 'Mendampingi mahasiswa dalam mempelajari dasar-dasar pemrograman, sintaks, serta logika pemrograman melalui praktikum.',
                'icon'        => 'fa-terminal',
                'accent'      => '#c084fc',
                'grad'        => 'linear-gradient(90deg,#c084fc,#e879f9)',
                'is_coord'    => true,
                'certificates' => [
                                    [
                                        'src' => '/images/assistant/pemdas1.png',
                                        'caption' => 'Sertifikat Asisten — Basic Programming 2024/2025',
                                    ],
                                    [
                                        'src' => '/images/assistant/pemdas2.png',
                                        'caption' => 'Sertifikat Asisten — Basic Programming 2024/2025',
                                    ],
                                ],
            ],
            [
                'course'      => 'Data Structures Practicum',
                'code'        => 'IF21203 · Semester Genap 2024/2025',
                'position'    => 'Koordinator Asisten',
                'desc'        => 'Mendampingi mahasiswa dalam memahami implementasi struktur data dan algoritma melalui kegiatan praktikum.',
                'icon'        => 'fa-code-branch',
                'accent'      => '#f472b6',
                'grad'        => 'linear-gradient(90deg,#e879f9,#f472b6)',
                'is_coord'    => true,
                'certificates' => [
                                    [
                                        'src' => '/images/assistant/strukdat2.png',
                                        'caption' => 'Sertifikat Asisten — Data Structures 2024/2025',
                                    ],
                                    [
                                        'src' => '/images/assistant/strukdat3.png',
                                        'caption' => 'Sertifikat Asisten — Data Structures 2024/2025',
                                    ],
                                ],
            ],
        ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($experiences as $expIndex => $item)
            <div class="relative overflow-hidden rounded-[18px] p-5 teknis-card reveal-fade" data-reveal data-delay="{{ $expIndex * 120 }}"
                 style="background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.15); backdrop-filter:blur(14px);">

                {{-- Top accent bar --}}
                <div class="absolute top-0 left-0 right-0 h-[2px] rounded-t-[18px]"
                     style="background:{{ $item['grad'] }};"></div>

                {{-- Header: icon + nama + posisi badge --}}
                <div class="flex items-start justify-between gap-3 mb-3">
                    <div class="flex items-center gap-[10px]">
                        <div class="w-10 h-10 rounded-[12px] flex items-center justify-center flex-shrink-0 teknis-icon"
                             style="background:{{ $item['accent'] }}28; color:#f1f5f9; border:1px solid {{ $item['accent'] }}40; font-size:16px;">
                            <i class="fa-solid {{ $item['icon'] }}"></i>
                        </div>
                        <div>
                            <p style="font-size:14px; font-weight:700; color:#f1f5f9; line-height:1.25;">{{ $item['course'] }}</p>
                            <p style="font-size:11px; color:#bec7d4; margin-top:3px;">{{ $item['code'] }}</p>
                        </div>
                    </div>

                    {{-- Posisi badge --}}
                    <div class="inline-flex items-center gap-[6px] rounded-full px-3 py-[5px] flex-shrink-0 {{ $item['is_coord'] ? 'coord-badge' : '' }}"
                         style="font-size:11px; background:{{ $item['accent'] }}20; border:1px solid {{ $item['accent'] }}45;">
                        @if($item['is_coord'])
                            <i class="fa-solid fa-star" style="font-size:9px; color:{{ $item['accent'] }};"></i>
                        @else
                            <i class="fa-solid fa-circle" style="font-size:7px; color:{{ $item['accent'] }};"></i>
                        @endif
                        <span style="color:#f1f5f9;">{{ $item['position'] }}</span>
                    </div>
                </div>

                {{-- Divider --}}
                <div class="mb-3" style="height:1px; background:rgba(255,255,255,0.08);"></div>

                {{-- Desc + Certificate thumbnail sejajar --}}
                <div style="display:flex; align-items:flex-start; gap:12px;">

                    {{-- Deskripsi (kiri) --}}
                    <p style="flex:1; font-size:12px; color:#cbd5e1; line-height:1.65;">{{ $item['desc'] }}</p>

                    {{-- Thumbnail sertifikat (kanan) --}}
                    @if(!empty($item['certificates']))
                    <button
                        type="button"
                        onclick="openCertLightbox({{ $expIndex }})"
                        class="cert-thumb-btn"
                        style="
                            flex-shrink:0; width:72px; height:56px;
                            border-radius:10px; overflow:hidden;
                            border:1.5px solid {{ $item['accent'] }}45;
                            cursor:pointer; padding:0;
                            background:rgba(255,255,255,0.06);
                            transition:transform .15s, box-shadow .15s;
                            position:relative;
                        "
                        onmouseover="this.style.transform='scale(1.07)'; this.style.boxShadow='0 0 0 2px {{ $item['accent'] }}70';"
                        onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';"
                        aria-label="Lihat sertifikat {{ $item['certificates'][0]['caption'] }}"
                        title="{{ $item['certificates'][0]['caption'] }}"
                    >
                        <img
                            src="{{ $item['certificates'][0]['src'] }}"
                            alt="{{ $item['certificates'][0]['caption'] }}"
                            style="width:100%; height:100%; object-fit:cover; display:block;"
                            onerror="certThumbFallback(this, '{{ $item['accent'] }}')"
                        >
                        {{-- overlay hint --}}
                        <div style="
                            position:absolute; inset:0;
                            background:linear-gradient(to top, {{ $item['accent'] }}88 0%, transparent 60%);
                            display:flex; align-items:flex-end; justify-content:center;
                            padding-bottom:4px;
                        ">
                            <i class="fa-solid fa-magnifying-glass" style="font-size:10px; color:#fff;"></i>
                        </div>
                        <div class="cert-shine"></div>
                    </button>
                    @endif

                </div>

            </div>
            @endforeach
        </div>

    </div>
</section>


{{-- =========================================================
     CERTIFICATE LIGHTBOX — letakkan di luar loop, sebelum </body>
     ========================================================= --}}
<div
    id="cert-lightbox"
    onclick="if(event.target===this) closeCertLightbox()"
    style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(0,0,0,0.55);
           backdrop-filter:blur(8px); align-items:center; justify-content:center;"
    role="dialog" aria-modal="true" aria-label="Lightbox sertifikat"
>
    <div style="position:relative; width:min(640px,92vw); display:flex; flex-direction:column; align-items:center; gap:16px;">

        {{-- Tombol tutup --}}
        <button
            onclick="closeCertLightbox()"
            style="position:absolute; top:-14px; right:-14px; z-index:3; width:34px; height:34px; border-radius:50%; background:rgba(255,255,255,0.12); border:1px solid rgba(255,255,255,0.25); color:#fff; font-size:18px; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:background .15s;"
            onmouseover="this.style.background='rgba(255,255,255,0.22)'"
            onmouseout="this.style.background='rgba(255,255,255,0.12)'"
            aria-label="Tutup"
        >&#x2715;</button>

        {{-- Foto sertifikat --}}
        <div style="position:relative; width:100%;  overflow:hidden; background:#1e2535; min-height:260px; display:flex; align-items:center; justify-content:center;">

            <button id="cert-lb-prev" onclick="certLbNavigate(-1)" aria-label="Sertifikat sebelumnya"
                style="position:absolute; left:12px; top:50%; transform:translateY(-50%); z-index:2; width:44px; height:44px; border-radius:50%; background:rgba(0,0,0,0.55); border:1px solid rgba(255,255,255,0.18); color:#fff; font-size:22px; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:background .15s;"
                onmouseover="this.style.background='rgba(0,0,0,0.8)'" onmouseout="this.style.background='rgba(0,0,0,0.55)'"
            >&#8592;</button>

            <img id="cert-lb-img" src="" alt=""
                style="width:100%; max-height:480px; object-fit:contain; display:block;"
                onerror="this.style.display='none'; document.getElementById('cert-lb-fallback').style.display='flex';"
            >
            <div id="cert-lb-fallback" style="display:none; flex-direction:column; align-items:center; gap:12px; padding:60px 0; color:#64748b;">
                <i class="fa-regular fa-id-card" style="font-size:56px;"></i>
                <span style="font-size:13px;">Sertifikat tidak dapat dimuat</span>
            </div>

            <button id="cert-lb-next" onclick="certLbNavigate(1)" aria-label="Sertifikat berikutnya"
                style="position:absolute; right:12px; top:50%; transform:translateY(-50%); z-index:2; width:44px; height:44px; border-radius:50%; background:rgba(0,0,0,0.55); border:1px solid rgba(255,255,255,0.18); color:#fff; font-size:22px; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:background .15s;"
                onmouseover="this.style.background='rgba(0,0,0,0.8)'" onmouseout="this.style.background='rgba(0,0,0,0.55)'"
            >&#8594;</button>

        </div>

        {{-- Caption & counter --}}
        <div style="text-align:center; padding:0 8px;">
            <p id="cert-lb-caption" style="font-size:14px; color:white; font-weight:500; margin-bottom:4px;"></p>
            <p id="cert-lb-counter" style="font-size:12px; color:#e2e8f0;"></p>
        </div>

        {{-- Strip thumbnail navigasi --}}
        <div id="cert-lb-strip" style="display:flex; gap:8px; justify-content:center; flex-wrap:wrap;"></div>

    </div>
</div>

<style>

/* ===== Fade sederhana (heading & card) ===== */

.reveal-fade{
    opacity:0;
    transform:translateY(30px);
    transition: opacity .7s ease, transform .7s cubic-bezier(.16,1,.3,1);
}

.reveal-fade.is-visible{
    opacity:1;
    transform:translateY(0);
}

/* ===== Card sedikit scale saat muncul ===== */

.teknis-card{
    transform:translateY(30px) scale(.97);
}

.teknis-card.is-visible{
    transform:translateY(0) scale(1);
}

.teknis-card:hover{
    border-color:rgba(255,255,255,0.3) !important;
    transform:translateY(-4px) scale(1) !important;
    transition: transform .3s ease, border-color .3s ease;
}

/* ===== Icon pop saat card muncul + hover wiggle ===== */

.teknis-icon{
    transform:scale(.5) rotate(-20deg);
    opacity:0;
    transition: transform .5s cubic-bezier(.34,1.56,.64,1), opacity .4s ease;
    transition-delay:.2s;
}

.reveal-fade.is-visible .teknis-icon{
    transform:scale(1) rotate(0deg);
    opacity:1;
}

.teknis-card:hover .teknis-icon{
    transform:scale(1.12) rotate(0deg) !important;
    transition: transform .25s ease;
}

/* ===== Badge Koordinator: pulsa halus ===== */

.coord-badge{
    animation: coord-pulse 2.4s ease-in-out infinite;
}

@keyframes coord-pulse{
    0%, 100%{
        box-shadow: 0 0 0 0 rgba(232,121,249,.35);
    }
    50%{
        box-shadow: 0 0 0 5px rgba(232,121,249,0);
    }
}

/* ===== Cert thumbnail shine sekali saat card muncul ===== */

.cert-thumb-btn{
    opacity:0;
    transform:scale(.85);
    transition: opacity .5s ease, transform .5s cubic-bezier(.34,1.56,.64,1);
    transition-delay:.35s;
}

.reveal-fade.is-visible .cert-thumb-btn{
    opacity:1;
    transform:scale(1);
}

.cert-shine{
    position:absolute;
    top:0; left:-60%;
    width:40%; height:100%;
    background:linear-gradient(120deg, transparent, rgba(255,255,255,.35), transparent);
    transform:skewX(-20deg);
    pointer-events:none;
    opacity:0;
}

.reveal-fade.is-visible .cert-shine{
    animation: cert-shine-anim 1.1s ease .6s 1;
}

@keyframes cert-shine-anim{
    0%{
        left:-60%;
        opacity:0;
    }
    15%{
        opacity:1;
    }
    100%{
        left:130%;
        opacity:0;
    }
}

</style>

<script>
    function certThumbFallback(el, accent) {
        el.style.display = 'none';
        var fb = document.createElement('div');
        fb.style.cssText = 'width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:' + accent + ';font-size:22px;';
        fb.innerHTML = '<i class="fa-regular fa-id-card"></i>';
        el.parentElement.appendChild(fb);
    }

    @php
        $certLbData = array_map(function($exp) {
    return [
        'accent' => $exp['accent'],
        'certificates' => $exp['certificates'] ?? [],
    ];
}, $experiences);
    @endphp
    var certLbData = @json($certLbData);

    // Flat list semua sertifikat untuk navigasi lintas kartu
    var certList = [];
    certLbData.forEach(function(exp, expIdx) {

    exp.certificates.forEach(function(cert) {

        certList.push({
            src: cert.src,
            caption: cert.caption,
            accent: exp.accent,
            expIdx: expIdx,
        });

    });

});

    var certLbIdx = 0;

    function openCertLightbox(expIndex) {
        for (var i = 0; i < certList.length; i++) {
            if (certList[i].expIdx === expIndex) { certLbIdx = i; break; }
        }
        renderCertLightbox();
        document.getElementById('cert-lightbox').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeCertLightbox() {
        document.getElementById('cert-lightbox').style.display = 'none';
        document.body.style.overflow = '';
    }

    function certLbNavigate(dir) {
        certLbIdx = (certLbIdx + dir + certList.length) % certList.length;
        renderCertLightbox();
    }

    function renderCertLightbox() {
        var cert  = certList[certLbIdx];
        var total = certList.length;

        var img      = document.getElementById('cert-lb-img');
        var fallback = document.getElementById('cert-lb-fallback');
        img.src              = cert.src;
        img.alt              = cert.caption;
        img.style.display    = 'block';
        fallback.style.display = 'none';

        document.getElementById('cert-lb-caption').textContent = cert.caption;
        document.getElementById('cert-lb-counter').textContent = (certLbIdx + 1) + ' dari ' + total + ' sertifikat';

        document.getElementById('cert-lb-prev').style.opacity = total > 1 ? '1' : '0';
        document.getElementById('cert-lb-next').style.opacity = total > 1 ? '1' : '0';

        var strip = document.getElementById('cert-lb-strip');
        strip.innerHTML = '';
        certList.forEach(function(c, i) {
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.setAttribute('aria-label', c.caption);
            btn.style.cssText =
                'width:64px;height:48px;border-radius:8px;overflow:hidden;cursor:pointer;padding:0;' +
                'border:2px solid ' + (i === certLbIdx ? c.accent : 'transparent') + ';' +
                'transition:border-color .15s,transform .12s;flex-shrink:0;background:rgba(255,255,255,0.06);';

            var img2 = document.createElement('img');
            img2.src = c.src;
            img2.alt = c.caption;
            img2.style.cssText = 'width:100%;height:100%;object-fit:cover;display:block;';
            img2.onerror = function() {
                this.style.display = 'none';
                var fb = document.createElement('div');
                fb.style.cssText = 'width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:' + c.accent + ';font-size:14px;';
                fb.innerHTML = '<i class="fa-regular fa-id-card"></i>';
                this.parentElement.appendChild(fb);
            };

            btn.appendChild(img2);
            btn.addEventListener('click', function() { certLbIdx = i; renderCertLightbox(); });
            strip.appendChild(btn);
        });
    }

    document.addEventListener('keydown', function(e) {
        if (document.getElementById('cert-lightbox').style.display !== 'flex') return;
        if (e.key === 'Escape')     closeCertLightbox();
        if (e.key === 'ArrowLeft')  certLbNavigate(-1);
        if (e.key === 'ArrowRight') certLbNavigate(1);
    });

    // ================= ANIMASI SCROLL (REPEATABLE) =================
    (function () {

        var section = document.getElementById('teknis');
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