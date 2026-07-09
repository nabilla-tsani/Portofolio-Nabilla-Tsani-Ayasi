<section id="magang" class="py-20 px-8 lg:px-20">
    <div class="max-w-7xl mx-auto">

        <div class="text-center mb-12 reveal-fade" data-reveal>
            <span class="tracking-[0.2em] uppercase text-xs font-bold" style="color:#a5b4fc;">Career Journey</span>
            <h2 class="text-3xl font-bold text-white mt-2">Pengalaman Magang</h2>
        </div>

        <div class="relative" id="magang-timeline">

            {{-- Garis tengah (background statis + garis animasi di atasnya) --}}
            <div class="absolute left-4 lg:left-1/2 -translate-x-1/2 top-0 bottom-0 w-[2px]"
                style="background:rgba(255,255,255,0.08);"></div>

            <div id="magang-line-fill" class="absolute left-4 lg:left-1/2 -translate-x-1/2 top-0 bottom-0 w-[2px]"
                style="background:linear-gradient(to bottom,#818cf8,#a78bfa,#c084fc,#f472b6);
                        clip-path: inset(0 0 100% 0);
                        transition: clip-path .15s linear;
                        box-shadow:0 0 10px rgba(167,139,250,.5);">
            </div>

            @php
            $internships = [
                [
                    'side'        => 'left',
                    'company'     => 'PT. Pupuk Kujang',
                    'role'        => 'Program Magang MAGENTA BUMN – Sistem Manajemen Terintegrasi & Inovasi',
                    'period'      => 'Juni — Present',
                    'desc'        => [
                        'Mengelola dokumen sistem manajemen, mencakup peninjauan, pendokumentasian, revisi, evaluasi, pengarsipan, serta adopsi/pengesahan dokumen sesuai dengan peraturan yang berlaku dan kebutuhan perusahaan.',
                        'Mendukung kegiatan administrasi dan koordinasi sistem manajemen, termasuk penyusunan laporan berkala serta partisipasi dalam rapat dan kegiatan koordinasi terkait dokumen sistem manajemen.',
                    ],
                    'tags'        => ['Microsoft Office', 'Dokumentasi', 'Administrasi', 'Analisis Sistem Manajemen', 'Evaluasi Dokumen', 'Penyusunan Laporan', 'Pengarsipan Dokumen', 'Kepatuhan Peraturan'],
                    'icon'        => asset('images/kujang.png'),
                    'accent'      => '#818cf8',
                    'certificate' => [
                        'src'     => '/images/magenta.png',
                        'caption' => 'Bukti Pelaksanaan Magang Magenta — PT. Pupuk Kujang',
                    ],
                ],
                [
                    'side'        => 'right',
                    'company'     => 'CV Jenderal Solusi Digital',
                    'role'        => 'Web Developer Intern',
                    'period'      => 'September 2025 — Februari 2026',
                    'desc'        => [
                        'Menganalisis dan menerjemahkan kebutuhan bisnis menjadi lebih dari 10 fitur sistem serta desain UI/UX yang ramah pengguna.',
                        'Menyusun dokumentasi sistem (URS & SRS) sebagai acuan pengembangan.',
                        'Mengelola proses pengembangan dari awal hingga akhir untuk memastikan penyelesaian tepat waktu dan hasil berkualitas tinggi.',
                        'Mengintegrasikan fitur AI untuk meningkatkan efisiensi sistem dan mendukung pengambilan keputusan.',
                    ],
                    'tags'        => ['Laravel', 'Livewire', 'Tailwind CSS', 'Alpine.js', 'JavaScript', 'HTML/CSS', 'Git', 'AI Integration', 'Requirements Analysis', 'UI/UX Design', 'Documentation', 'Testing'],
                    'icon'        => asset('images/jenderal.png'),
                    'accent'      => '#a78bfa',
                    'certificate' => [
                        'src'     => '/images/cvjenderal.png',
                        'caption' => 'Sertifikat Magang — CV Jenderal Solusi Digital',
                    ],
                ],
                [
                    'side'        => 'left',
                    'company'     => 'PT Kereta Api Indonesia (Persero) DAOP V Purwokerto',
                    'role'        => 'Administrasi Proyek Intern',
                    'period'      => 'Juli — Agustus 2024',
                    'desc'        => [
                        'Mengolah data pemeliharaan dan penganggaran menggunakan Microsoft Excel untuk meningkatkan efisiensi dan akurasi pelaporan.',
                        'Mengembangkan aplikasi sederhana untuk mendigitalkan proses pelaporan manual, sehingga menjadi lebih cepat dan terstruktur.',
                        'Menyusun laporan kemajuan proyek berbasis data, dokumentasi teknis, dan sistem pengarsipan proyek yang teratur.',
                    ],
                    'tags'        => ['Microsoft Office', 'Data Analysis', 'Project Documentation', 'Archive Management'],
                    'icon'        => asset('images/kai.jpg'),
                    'accent'      => '#c084fc',
                    'certificate' => [
                        'src'     => '/images/ptkai.png',
                        'caption' => 'Surat Keterangan Magang — PT Kereta Api Indonesia DAOP V',
                    ],
                ],
            ];
            @endphp

            @foreach($internships as $internIdx => $item)
            <div class="grid grid-cols-[32px_1fr] lg:grid-cols-[1fr_72px_1fr] items-start mb-5 last:mb-0 relative z-10 timeline-row" data-reveal data-side="{{ $item['side'] }}">

                {{-- Kolom kiri / Kartu Kiri --}}
                @if($item['side'] === 'left')
                <div class="timeline-card-wrap order-2 lg:order-1 pl-3 lg:pl-0 lg:pr-3 pt-1" style="padding-top:4px;">
                    <div class="relative overflow-hidden rounded-[18px] p-4"
                          style="background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.15); backdrop-filter:blur(14px);">
                        <div class="absolute left-0 top-0 bottom-0 w-[3px] rounded-l-[18px] lg:hidden"
                             style="background:{{ $item['accent'] }};"></div>
                        <div class="absolute right-0 top-0 bottom-0 w-[3px] rounded-r-[18px] hidden lg:block"
                             style="background:{{ $item['accent'] }};"></div>
                        <div class="absolute right-[-26px] top-[26px] h-px w-[26px] hidden lg:block"
                             style="background:rgba(255,255,255,0.2);"></div>
                        <div class="absolute left-[-26px] top-[26px] h-px w-[26px] lg:hidden"
                             style="background:rgba(255,255,255,0.2);"></div>

                        {{-- Header --}}
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-2 mb-2">
                            <div class="flex items-center gap-[9px]">
                                <div class="w-8 h-8 rounded-[8px] flex items-center justify-center flex-shrink-0"
                                     style="background:#ffffff; border:1px solid rgba(255,255,255,.35); box-shadow:0 6px 16px rgba(0,0,0,.15);">
                                    @if(Str::startsWith($item['icon'], 'http'))
                                        <img src="{{ $item['icon'] }}" alt="" class="w-6 h-6 object-contain">
                                    @else
                                        <i class="fa-solid {{ $item['icon'] }}"></i>
                                    @endif
                                </div>
                                <div>
                                    <p class="text-sm md:text-base font-bold text-slate-100 leading-tight">{{ $item['company'] }}</p>
                                    <p class="text-xs md:text-sm font-semibold text-slate-300 mt-0.5">{{ $item['role'] }}</p>
                                </div>
                            </div>
                            <div class="inline-flex items-center gap-1 rounded-full px-[9px] py-[3px] flex-shrink-0 text-[10px] md:text-xs"
                                 style="color:#fff; background:#94a3b8; border:1px solid rgba(255,255,255,0.12);">
                                <i class="fa-regular fa-calendar" class="text-[10px] md:text-xs"></i> {{ $item['period'] }}
                            </div>
                        </div>

                        <div style="display:flex; align-items:flex-start; gap:10px; margin-bottom:12px;">
                            <ul class="text-xs md:text-sm text-slate-300 leading-relaxed" style="flex:1; padding-left:18px; list-style-type:disc; margin:0;">
                                @foreach($item['desc'] as $point)
                                    <li class="mb-1">{{ $point }}</li>
                                @endforeach
                            </ul>
                            {{-- Thumbnail sertifikat --}}
                            @if(!empty($item['certificate']))
                            <button
                                type="button"
                                onclick="openInternCert({{ $internIdx }})"
                                style="flex-shrink:0; width:68px; height:56px; border-radius:9px; overflow:hidden; border:1.5px solid {{ $item['accent'] }}50; cursor:pointer; padding:0; background:rgba(255,255,255,0.06); transition:transform .15s, box-shadow .15s; position:relative;"
                                onmouseover="this.style.transform='scale(1.07)'; this.style.boxShadow='0 0 0 2px {{ $item['accent'] }}70';"
                                onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';"
                                aria-label="Lihat {{ $item['certificate']['caption'] }}"
                                title="{{ $item['certificate']['caption'] }}"
                            >
                                <img
                                    src="{{ $item['certificate']['src'] }}"
                                    alt="{{ $item['certificate']['caption'] }}"
                                    style="width:100%; height:100%; object-fit:cover; display:block;"
                                    onerror="internCertFallback(this, '{{ $item['accent'] }}')"
                                >
                                <div style="position:absolute; inset:0; background:linear-gradient(to top, {{ $item['accent'] }}99 0%, transparent 55%); display:flex; align-items:flex-end; justify-content:center; padding-bottom:4px;">
                                    <i class="fa-solid fa-magnifying-glass" style="font-size:9px; color:#fff;"></i>
                                </div>
                            </button>
                            @endif
                        </div>

                        <div class="flex flex-wrap gap-[6px]">
                            @foreach($item['tags'] as $tag)
                            <span class="rounded-full px-[10px] py-[3px] text-[10px] md:text-xs font-medium"
                                  style="color:#e2e8f0; background:rgba(255,255,255,0.07); border:1px solid rgba(255,255,255,0.13);">
                                {{ $tag }}
                            </span>
                            @endforeach
                        </div>
                    </div>
                </div>
                @else
                <div class="order-3 hidden lg:block lg:order-1"></div>
                @endif

                {{-- Dot tengah --}}
                <div class="flex justify-center order-1 lg:order-2" style="padding-top:18px;">
                    <div class="timeline-dot w-4 h-4 rounded-full"
                         style="background:{{ $item['accent'] }}; border:3px solid #fff; box-shadow:0 0 0 3px {{ $item['accent'] }}40;">
                    </div>
                </div>

                {{-- Kolom kanan / Kartu Kanan --}}
                @if($item['side'] === 'right')
                <div class="timeline-card-wrap order-2 lg:order-3 pl-3 pt-1" style="padding-top:4px;">
                    <div class="relative overflow-hidden rounded-[18px] p-4"
                          style="background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.15); backdrop-filter:blur(14px);">
                        <div class="absolute left-0 top-0 bottom-0 w-[3px] rounded-l-[18px]"
                             style="background:{{ $item['accent'] }};"></div>
                        <div class="absolute left-[-26px] top-[26px] h-px w-[26px]"
                             style="background:rgba(255,255,255,0.2);"></div>

                        {{-- Header --}}
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-2 mb-2">
                            <div class="flex items-center gap-[9px]">
                                <div class="w-8 h-8 rounded-[8px] flex items-center justify-center flex-shrink-0"
                                     style="background:#ffffff; border:1px solid rgba(255,255,255,.35); box-shadow:0 6px 16px rgba(0,0,0,.15);">
                                    @if(Str::startsWith($item['icon'], 'http'))
                                        <img src="{{ $item['icon'] }}" alt="" class="w-6 h-6 object-contain">
                                    @else
                                        <i class="fa-solid {{ $item['icon'] }}"></i>
                                    @endif
                                </div>
                                <div>
                                    <p class="text-sm md:text-base font-bold text-slate-100 leading-tight">{{ $item['company'] }}</p>
                                    <p class="text-xs md:text-sm font-semibold text-slate-300 mt-0.5">{{ $item['role'] }}</p>
                                </div>
                            </div>
                            <div class="inline-flex items-center gap-1 rounded-full px-[9px] py-[3px] flex-shrink-0 text-[10px] md:text-xs"
                                 style="color:#fff; background:#94a3b8; border:1px solid rgba(255,255,255,0.12);">
                                <i class="fa-regular fa-calendar" class="text-[10px] md:text-xs"></i> {{ $item['period'] }}
                            </div>
                        </div>

                        <div style="display:flex; align-items:flex-start; gap:10px; margin-bottom:12px;">
                            <ul class="text-xs md:text-sm text-slate-300 leading-relaxed" style="flex:1; padding-left:18px; list-style-type:disc; margin:0;">
                                @foreach($item['desc'] as $point)
                                    <li class="mb-1">{{ $point }}</li>
                                @endforeach
                            </ul>
                            {{-- Thumbnail sertifikat --}}
                            @if(!empty($item['certificate']))
                            <button
                                type="button"
                                onclick="openInternCert({{ $internIdx }})"
                                style="flex-shrink:0; width:68px; height:56px; border-radius:9px; overflow:hidden; border:1.5px solid {{ $item['accent'] }}50; cursor:pointer; padding:0; background:rgba(255,255,255,0.06); transition:transform .15s, box-shadow .15s; position:relative;"
                                onmouseover="this.style.transform='scale(1.07)'; this.style.boxShadow='0 0 0 2px {{ $item['accent'] }}70';"
                                onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';"
                                aria-label="Lihat {{ $item['certificate']['caption'] }}"
                                title="{{ $item['certificate']['caption'] }}"
                            >
                                <img
                                    src="{{ $item['certificate']['src'] }}"
                                    alt="{{ $item['certificate']['caption'] }}"
                                    style="width:100%; height:100%; object-fit:cover; display:block;"
                                    onerror="internCertFallback(this, '{{ $item['accent'] }}')"
                                >
                                <div style="position:absolute; inset:0; background:linear-gradient(to top, {{ $item['accent'] }}99 0%, transparent 55%); display:flex; align-items:flex-end; justify-content:center; padding-bottom:4px;">
                                    <i class="fa-solid fa-magnifying-glass" style="font-size:9px; color:#fff;"></i>
                                </div>
                            </button>
                            @endif
                        </div>

                        <div class="flex flex-wrap gap-[6px]">
                            @foreach($item['tags'] as $tag)
                            <span class="rounded-full px-[10px] py-[3px] text-[10px] md:text-xs font-medium"
                                  style="color:#e2e8f0; background:rgba(255,255,255,0.07); border:1px solid rgba(255,255,255,0.13);">
                                {{ $tag }}
                            </span>
                            @endforeach
                        </div>
                    </div>
                </div>
                @else
                <div class="order-3 hidden lg:block lg:order-3"></div>
                @endif

            </div>
            @endforeach

        </div>
    </div>
</section>


{{-- =========================================================
     INTERN CERTIFICATE LIGHTBOX — letakkan sebelum </body>
     ========================================================= --}}
<div
    id="intern-cert-lightbox"
    onclick="if(event.target===this) closeInternCert()"
    style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(0,0,0,0.55);
           backdrop-filter:blur(8px); align-items:center; justify-content:center;"
    role="dialog" aria-modal="true" aria-label="Sertifikat magang"
>
    <div style="position:relative; width:min(640px,92vw); display:flex; flex-direction:column; align-items:center; gap:16px;">

        {{-- Tombol tutup --}}
        <button
            onclick="closeInternCert()"
            style="position:absolute; top:-14px; right:-14px; z-index:3; width:34px; height:34px; border-radius:50%; background:rgba(255,255,255,0.12); border:1px solid rgba(255,255,255,0.25); color:#fff; font-size:18px; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:background .15s;"
            onmouseover="this.style.background='rgba(255,255,255,0.22)'"
            onmouseout="this.style.background='rgba(255,255,255,0.12)'"
            aria-label="Tutup"
        >&#x2715;</button>

        {{-- Gambar sertifikat --}}
        <div style="position:relative; width:100%; overflow:hidden; background:transparent; min-height:260px; display:flex; align-items:center; justify-content:center;">

            <button id="intern-cert-prev" onclick="internCertNav(-1)" aria-label="Sebelumnya"
                style="position:absolute; left:12px; top:50%; transform:translateY(-50%); z-index:2; width:44px; height:44px; border-radius:50%; background:rgba(0,0,0,0.55); border:1px solid rgba(255,255,255,0.18); color:#fff; font-size:22px; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:background .15s;"
                onmouseover="this.style.background='rgba(0,0,0,0.8)'" onmouseout="this.style.background='rgba(0,0,0,0.55)'"
            >&#8592;</button>

            <img id="intern-cert-img" src="" alt=""
                style="width:100%; max-height:400px; object-fit:contain; display:block;"
                onerror="this.style.display='none'; document.getElementById('intern-cert-fallback').style.display='flex';"
            >
            <div id="intern-cert-fallback"
                style="display:none; flex-direction:column; align-items:center; gap:12px; padding:60px 0; color:#64748b;">
                <i class="fa-regular fa-id-card" style="font-size:56px;"></i>
                <span style="font-size:13px;">Sertifikat tidak dapat dimuat</span>
            </div>

            <button id="intern-cert-next" onclick="internCertNav(1)" aria-label="Berikutnya"
                style="position:absolute; right:12px; top:50%; transform:translateY(-50%); z-index:2; width:44px; height:44px; border-radius:50%; background:rgba(0,0,0,0.55); border:1px solid rgba(255,255,255,0.18); color:#fff; font-size:22px; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:background .15s;"
                onmouseover="this.style.background='rgba(0,0,0,0.8)'" onmouseout="this.style.background='rgba(0,0,0,0.55)'"
            >&#8594;</button>
        </div>

        {{-- Caption & counter --}}
        <div style="text-align:center; padding:0 8px;">
            <p id="intern-cert-caption" style="font-size:14px; color:#e2e8f0; font-weight:500; margin-bottom:4px;"></p>
            <p id="intern-cert-counter" style="font-size:12px; color:#e2e8f0;"></p>
        </div>

        {{-- Strip thumbnail --}}
        <div id="intern-cert-strip" style="display:flex; gap:8px; justify-content:center; flex-wrap:wrap;"></div>

    </div>
</div>

<style>

/* ===== Fade sederhana untuk heading ===== */

.reveal-fade{
    opacity:0;
    transform:translateY(25px);
    transition: opacity .7s ease, transform .7s cubic-bezier(.16,1,.3,1);
}

.reveal-fade.is-visible{
    opacity:1;
    transform:translateY(0);
}

/* ===== Baris timeline (kartu slide-in kiri/kanan) ===== */

.timeline-card-wrap{
    opacity:0;
    transition: opacity .7s ease, transform .7s cubic-bezier(.16,1,.3,1);
}

.timeline-row[data-side="left"] .timeline-card-wrap{
    transform:translateX(-60px);
}

.timeline-row[data-side="right"] .timeline-card-wrap{
    transform:translateX(60px);
}

@media (max-width: 1023px) {
    .timeline-row[data-side="left"] .timeline-card-wrap{
        transform:translateX(60px);
    }
}

.timeline-row.is-visible .timeline-card-wrap{
    opacity:1;
    transform:translateX(0);
}

/* ===== Dot: pop + ripple saat muncul ===== */

.timeline-dot{
    transform:scale(0);
    opacity:0;
    transition: transform .5s cubic-bezier(.34,1.56,.64,1), opacity .3s ease;
    transition-delay:.35s;
}

.timeline-row.is-visible .timeline-dot{
    transform:scale(1);
    opacity:1;
}

.timeline-row.is-visible .timeline-dot{
    animation: dot-ripple 1.8s ease-out .6s 1;
}

@keyframes dot-ripple{
    0%{
        box-shadow: 0 0 0 0 currentColor;
    }
    100%{
        box-shadow: 0 0 0 14px transparent;
    }
}

</style>

<script>
    function internCertFallback(el, accent) {
        el.style.display = 'none';
        var fb = document.createElement('div');
        fb.style.cssText = 'width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:' + accent + ';font-size:22px;';
        fb.innerHTML = '<i class="fa-regular fa-id-card"></i>';
        el.parentElement.appendChild(fb);
    }

    @php
        $internCertData = array_map(function($intern) {
            return [
                'accent'      => $intern['accent'],
                'certificate' => $intern['certificate'] ?? null,
            ];
        }, $internships);
    @endphp
    var internCertData = @json($internCertData);

    // Flat list hanya entri yang punya sertifikat
    var internCertList = [];
    internCertData.forEach(function(item, idx) {
        if (item.certificate) {
            internCertList.push({
                src:     item.certificate.src,
                caption: item.certificate.caption,
                accent:  item.accent,
                origIdx: idx,
            });
        }
    });

    var internCertIdx = 0;

    function openInternCert(internIndex) {
        for (var i = 0; i < internCertList.length; i++) {
            if (internCertList[i].origIdx === internIndex) { internCertIdx = i; break; }
        }
        renderInternCert();
        document.getElementById('intern-cert-lightbox').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeInternCert() {
        document.getElementById('intern-cert-lightbox').style.display = 'none';
        document.body.style.overflow = '';
    }

    function internCertNav(dir) {
        internCertIdx = (internCertIdx + dir + internCertList.length) % internCertList.length;
        renderInternCert();
    }

    function renderInternCert() {
        var cert  = internCertList[internCertIdx];
        var total = internCertList.length;

        var img      = document.getElementById('intern-cert-img');
        var fallback = document.getElementById('intern-cert-fallback');
        img.src              = cert.src;
        img.alt              = cert.caption;
        img.style.display    = 'block';
        fallback.style.display = 'none';

        document.getElementById('intern-cert-caption').textContent = cert.caption;
        document.getElementById('intern-cert-counter').textContent = (internCertIdx + 1) + ' dari ' + total + ' sertifikat';

        document.getElementById('intern-cert-prev').style.opacity = total > 1 ? '1' : '0';
        document.getElementById('intern-cert-next').style.opacity = total > 1 ? '1' : '0';

        var strip = document.getElementById('intern-cert-strip');
        strip.innerHTML = '';
        internCertList.forEach(function(c, i) {
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.setAttribute('aria-label', c.caption);
            btn.style.cssText =
                'width:64px;height:48px;border-radius:8px;overflow:hidden;cursor:pointer;padding:0;' +
                'border:2px solid ' + (i === internCertIdx ? c.accent : 'transparent') + ';' +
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
            btn.addEventListener('click', function() { internCertIdx = i; renderInternCert(); });
            strip.appendChild(btn);
        });
    }

    document.addEventListener('keydown', function(e) {
        if (document.getElementById('intern-cert-lightbox').style.display !== 'flex') return;
        if (e.key === 'Escape')     closeInternCert();
        if (e.key === 'ArrowLeft')  internCertNav(-1);
        if (e.key === 'ArrowRight') internCertNav(1);
    });

    // ================= ANIMASI SCROLL (REPEATABLE) =================
    (function () {

        var section = document.getElementById('magang');
        if (!section) return;

        var lineFill = document.getElementById('magang-line-fill');
        var rows     = section.querySelectorAll('.timeline-row');
        var fadeEls  = section.querySelectorAll('.reveal-fade');

        // ---- Fade heading ----
        var fadeObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                } else {
                    entry.target.classList.remove('is-visible');
                }
            });
        }, { threshold: 0.2 });

        fadeEls.forEach(function (el) { fadeObserver.observe(el); });

        // ---- Baris timeline (kartu + dot), berurutan dari atas ----
        var rowObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {

                var row = entry.target;

                if (entry.isIntersecting) {

                    clearTimeout(row._revealTimeout);
                    var index = Array.prototype.indexOf.call(rows, row);

                    row._revealTimeout = setTimeout(function () {
                        row.classList.add('is-visible');
                    }, index * 150);

                } else {
                    clearTimeout(row._revealTimeout);
                    row.classList.remove('is-visible');
                }

            });
        }, { threshold: 0.25 });

        rows.forEach(function (row) { rowObserver.observe(row); });

        // ---- Garis timeline mengikuti posisi scroll di dalam section ----
        function updateLineFill() {

            var containerEl = document.getElementById('magang-timeline');
            var rect = containerEl.getBoundingClientRect();
            var viewportH = window.innerHeight;

            var start = viewportH * 0.85;
            var total = rect.height + viewportH * 0.3;
            var progressed = start - rect.top;

            var pct = (progressed / total) * 100;
            pct = Math.max(0, Math.min(100, pct));

            // reveal dari atas: clip bagian bawah sebesar (100 - pct)%
            lineFill.style.clipPath = 'inset(0 0 ' + (100 - pct) + '% 0)';
        }

        window.addEventListener('scroll', updateLineFill, { passive: true });
        window.addEventListener('resize', updateLineFill);
        updateLineFill();

    })();
</script>