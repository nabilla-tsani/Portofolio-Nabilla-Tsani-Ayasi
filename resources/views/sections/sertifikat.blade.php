<section id="sertifikat" class="py-12 px-4 lg:px-20">
    <div class="max-w-7xl mx-auto">

        <div class="text-center mb-6 reveal-fade" data-reveal>
            <span class="tracking-[0.2em] uppercase text-xs font-bold" style="color:#a5b4fc;">Achievements</span>
            <h2 class="text-3xl font-bold text-white mt-2">Sertifikat</h2>
        </div>

        @php
        $certs = [
            ['name'=>'Content Creator','issuer'=>'BNSP','year'=>'2025','type'=>'sertifikasi','icon'=>'fa-file-lines','src'=>'/images/sertifikat/bnsp1.png'],
            ['name'=>'Copywriter','issuer'=>'BNSP','year'=>'2026','type'=>'sertifikasi','icon'=>'fa-pen-ruler','src'=>'/images/sertifikat/bnsp2.jpeg'],
            ['name'=>'Belajar Dasar Pemrograman Web','issuer'=>'Dicoding Indonesia','year'=>'2026','type'=>'sertifikasi','icon'=>'fa-brain','src'=>'/images/sertifikat/dicoding1.png'],
            ['name'=>'Memulai Pemrograman dengan C','issuer'=>'Dicoding Indonesia','year'=>'2026','type'=>'sertifikasi','icon'=>'fa-code','src'=>'/images/sertifikat/dicoding2.png'],
            ['name'=>'Belajar Dasar Pemrograman JavaScript','issuer'=>'Dicoding Indonesia','year'=>'2026','type'=>'sertifikasi','icon'=>'fa-database','src'=>'/images/sertifikat/dicoding3.png'],
            ['name'=>'Belajar Dasar Manajemen Proyek','issuer'=>'Dicoding Indonesia','year'=>'2026','type'=>'sertifikasi','icon'=>'fa-cloud','src'=>'/images/sertifikat/dicoding4.png'],
            ['name'=>'Google Analytics Certification','issuer'=>'Google Skillshop','year'=>'2026','type'=>'sertifikasi','icon'=>'fa-users','src'=>'/images/sertifikat/ga.png'],
            ['name'=>'Pelatihan Copywriter','issuer'=>'Belajarlagi','year'=>'2025','type'=>'pelatihan','icon'=>'fa-gear','src'=>'/images/sertifikat/pelatihan1.png'],
            ['name'=>'Pelatihan Content Creator','issuer'=>'Creativemu','year'=>'2024','type'=>'pelatihan','icon'=>'fa-chart-bar','src'=>'/images/sertifikat/pelatihan2.png'],
            ['name'=>'Teknik Pengambilan dan Editing Visual untuk Media Sosial','issuer'=>'Yureka Education Center','year'=>'2024','type'=>'pelatihan','icon'=>'fa-gear','src'=>'/images/sertifikat/pelatihan3.png'],
            ['name'=>'Finalis Gelora PKM Fakultas Teknik 2024','issuer'=>'FT Universitas Jenderal Soedirman','year'=>'2024','type'=>'penghargaan','icon'=>'fa-trophy','src'=>'/images/sertifikat/penghargaan1.png'],
            ['name'=>'Kompetensi Praktikum Pemrograman Web','issuer'=>'Laboratorium Informatika','year'=>'2023','type'=>'penghargaan','icon'=>'fa-medal','src'=>'/images/sertifikat/penghargaan2.png'],
        ];

        $types = [
            'sertifikasi' => ['label'=>'Sertifikasi','icon'=>'fa-certificate','accent'=>'#4f46e5','bg'=>'#eef2ff','border'=>'#c7d2fe','grad'=>'linear-gradient(135deg,#eef2ff,#e0e7ff)'],
            'pelatihan'   => ['label'=>'Pelatihan',  'icon'=>'fa-book-open',  'accent'=>'#7c3aed','bg'=>'#f5f3ff','border'=>'#ddd6fe','grad'=>'linear-gradient(135deg,#f5f3ff,#ede9fe)'],
            'penghargaan' => ['label'=>'Penghargaan','icon'=>'fa-trophy',     'accent'=>'#b45309','bg'=>'#fffbeb','border'=>'#fde68a','grad'=>'linear-gradient(135deg,#fffbeb,#fef3c7)'],
        ];

        $counts = [];
        foreach($types as $key => $t) {
            $counts[$key] = count(array_filter($certs, fn($c) => $c['type'] === $key));
        }
        @endphp

        {{-- Tab navigation --}}
        <div class="flex justify-center mb-6 reveal-fade px-4" data-reveal data-delay="100">
            <div class="ct-tab-container" style="display:inline-flex; gap:4px; background:#fff; border:1px solid #d1d5db; border-radius:12px; padding:4px; box-shadow:0 1px 3px rgba(0,0,0,0.08); max-width:100%; overflow-x:auto; scrollbar-width:none; -ms-overflow-style:none;">

                <button type="button" onclick="ctSwitch('all', this)" class="ct-tab" data-tab="all"
                    style="padding:6px 14px; border-radius:8px; border:none; font-size:12px; font-weight:600; cursor:pointer; background:#eef2ff; color:#4338ca; display:inline-flex; align-items:center; gap:6px; transition:all .22s; white-space:nowrap;">
                    Semua
                    <span class="ct-tab-count" style="font-size:10px; padding:1px 6px; border-radius:20px; background:#c7d2fe; color:#3730a3;">{{ count($certs) }}</span>
                </button>

                @foreach($types as $key => $type)
                <button type="button" onclick="ctSwitch('{{ $key }}', this)" class="ct-tab" data-tab="{{ $key }}"
                    style="padding:6px 14px; border-radius:8px; border:none; font-size:12px; font-weight:600; cursor:pointer; background:transparent; color:#6b7280; display:inline-flex; align-items:center; gap:6px; transition:all .22s; white-space:nowrap;">
                    <i class="fa-solid {{ $type['icon'] }}" style="font-size:11px;"></i>
                    {{ $type['label'] }}
                    <span class="ct-tab-count" style="font-size:10px; padding:1px 6px; border-radius:20px; background:#f3f4f6; color:#6b7280;">{{ $counts[$key] }}</span>
                </button>
                @endforeach

            </div>
        </div>

        {{-- Row per jenis --}}
        @foreach($types as $key => $type)
        <div class="ct-section-block reveal-fade" data-reveal data-section="{{ $key }}" data-delay="{{ 150 + $loop->index * 100 }}" style="margin-bottom:20px;">

            {{-- Section label --}}
            <div class="ct-section-label" style="display:flex; align-items:center; gap:8px; margin-bottom:10px;">
                <div style="width:24px; height:24px; border-radius:6px; display:flex; align-items:center; justify-content:center; background:{{ $type['bg'] }}; border:1px solid {{ $type['border'] }}; flex-shrink:0;">
                    <i class="fa-solid {{ $type['icon'] }}" style="font-size:11px; color:{{ $type['accent'] }};"></i>
                </div>
                <p style="font-size:13px; font-weight:700; color:#1f2937; margin:0;">{{ $type['label'] }}</p>
                <span style="font-size:10px; padding:1px 8px; border-radius:20px; background:{{ $type['bg'] }}; color:{{ $type['accent'] }}; border:1px solid {{ $type['border'] }};">{{ $counts[$key] }}</span>
                <div style="flex:1; height:1px; background:linear-gradient(90deg,{{ $type['border'] }},transparent);"></div>

                @if($counts[$key] > 5)
                <div style="display:flex; gap:4px; flex-shrink:0;">
                    <button type="button"
                        onclick="ctScroll('row-{{ $key }}', -1)"
                        style="width:24px; height:24px; border-radius:6px; border:1px solid {{ $type['border'] }}; background:{{ $type['bg'] }}; color:{{ $type['accent'] }}; font-size:11px; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:background .15s;"
                        onmouseover="this.style.background='{{ $type['border'] }}'" onmouseout="this.style.background='{{ $type['bg'] }}'"
                        aria-label="Geser kiri">&#8592;</button>
                    <button type="button"
                        onclick="ctScroll('row-{{ $key }}', 1)"
                        style="width:24px; height:24px; border-radius:6px; border:1px solid {{ $type['border'] }}; background:{{ $type['bg'] }}; color:{{ $type['accent'] }}; font-size:11px; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:background .15s;"
                        onmouseover="this.style.background='{{ $type['border'] }}'" onmouseout="this.style.background='{{ $type['bg'] }}'"
                        aria-label="Geser kanan">&#8594;</button>
                </div>
                @endif
            </div>

            {{-- Scroll row --}}
            <div style="position:relative;">
                <div style="position:absolute; right:0; top:0; bottom:0; width:32px; pointer-events:none; z-index:2;"></div>

                <div
                    id="row-{{ $key }}"
                    class="ct-scroll-row"
                    style="
                        display:grid;
                        grid-template-columns: repeat({{ $counts[$key] }}, calc((100% - (var(--cols-per-view) - 1) * 10px) / var(--cols-per-view)));
                        gap:10px;
                        overflow-x:auto;
                        scroll-behavior:smooth;
                        scrollbar-width:none;
                        -ms-overflow-style:none;
                        padding-bottom:2px;
                    "
                >
                    @php $rowOrder = 0; @endphp
                    @foreach($certs as $certIdx => $cert)
                    @if($cert['type'] === $key)
                    <div
                        class="ct-card ct-card-pop"
                        data-type="{{ $cert['type'] }}"
                        data-idx="{{ $certIdx }}"
                        style="transition-delay:{{ $rowOrder * 70 }}ms; border-radius:14px; border:1px solid rgba(255,255,255,0.15); background:rgba(61,66,96,0.45); overflow:hidden; cursor:pointer; min-width:0; box-shadow:0 2px 8px rgba(0,0,0,0.15); backdrop-filter:blur(8px); -webkit-backdrop-filter:blur(8px); display:flex; flex-direction:column;"
                        onmouseover="this.style.transform='translateY(-3px) scale(1)'; this.style.borderColor='{{ $type['accent'] }}'; this.style.boxShadow='0 6px 20px rgba(0,0,0,0.2)';"
                        onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.borderColor='rgba(255,255,255,0.15)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.15)';"
                        onclick="openCertModal({{ $certIdx }})"
                    >
                        {{-- Thumbnail --}}
                        <div style="height:90px; background:rgba(30,33,64,0.5); position:relative; overflow:hidden; display:flex; align-items:center; justify-content:center; padding:4px; flex-shrink:0;">
                            <div style="position:absolute;top:-15px;right:-15px;width:50px;height:50px;border-radius:50%;background:{{ $type['accent'] }};opacity:.12;pointer-events:none;"></div>

                            <img
                                src="{{ $cert['src'] }}"
                                alt="{{ $cert['name'] }}"
                                style="width:100%; height:100%; object-fit:contain; display:block; position:relative; z-index:1;"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                            >
                            <div style="display:none; align-items:center; justify-content:center; width:100%; height:100%; position:absolute; inset:0;">
                                <i class="fa-solid {{ $cert['icon'] }}" style="font-size:24px; color:{{ $type['accent'] }}; opacity:.75; position:relative; z-index:1;"></i>
                            </div>

                            <div style="position:absolute; bottom:0; left:0; right:0; height:2px; background:{{ $type['accent'] }}; opacity:.7; z-index:2;"></div>

                            <div style="position:absolute; inset:0; background:linear-gradient(to top,rgba(0,0,0,0.2) 0%,transparent 55%); display:flex; align-items:flex-end; justify-content:flex-end; padding:5px; z-index:2;">
                                <div style="width:18px; height:18px; border-radius:4px; background:rgba(255,255,255,0.15); display:flex; align-items:center; justify-content:center;">
                                    <i class="fa-solid fa-magnifying-glass" style="font-size:8px; color:#fff;"></i>
                                </div>
                            </div>
                        </div>

                        {{-- Body --}}
                        <div style="padding:8px 10px; background:rgba(20,24,55,0.4); flex:1; display:flex; flex-direction:column; justify-content:center;">
                            <p style="font-size:11px; font-weight:700; color:#f1f5f9; margin:0 0 2px; line-height:1.3; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
                                {{ $cert['name'] }}
                            </p>
                            <p style="font-size:10px; color:#94a3b8; margin:0;">{{ $cert['issuer'] }}</p>
                        </div>
                    </div>
                    @php $rowOrder++; @endphp
                    @endif
                    @endforeach
                </div>
            </div>
        </div>
        @endforeach

        {{-- Counter info --}}
        <div class="flex justify-center mt-1">
            <p id="ct-info" style="font-size:11px; color:#9ca3af;"></p>
        </div>

    </div>
</section>


{{-- LIGHTBOX MODAL --}}
<div
    id="cert-modal"
    onclick="if(event.target===this) closeCertModal()"
    style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(0,0,0,0.55);
           backdrop-filter:blur(8px); align-items:center; justify-content:center;"
    role="dialog" aria-modal="true" aria-label="Detail sertifikat"
>
    <div id="cert-modal-panel" style="position:relative; width:min(550px,92vw); display:flex; flex-direction:column; align-items:center; gap:10px;">

        <button onclick="closeCertModal()"
            style="position:absolute; top:-14px; right:-14px; z-index:3; width:30px; height:30px; border-radius:50%; background:#fff; border:1px solid #d1d5db; color:#374151; font-size:14px; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:background .15s; box-shadow:0 2px 6px rgba(0,0,0,0.15);"
            onmouseover="this.style.background='#f3f4f6'" onmouseout="this.style.background='#fff'"
            aria-label="Tutup">&#x2715;</button>

        <div style="position:relative; width:100%; overflow:hidden; background:transparent; min-height:200px; display:flex; align-items:center; justify-content:center;">
            <button id="cert-modal-prev" onclick="certModalNav(-1)" aria-label="Sebelumnya"
                style="position:absolute; left:10px; top:50%; transform:translateY(-50%); z-index:2; width:36px; height:36px; border-radius:50%; background:rgba(255,255,255,0.9); border:1px solid #d1d5db; color:#374151; font-size:18px; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:background .15s;"
                onmouseover="this.style.background='#f9fafb'" onmouseout="this.style.background='rgba(255,255,255,0.9)'"
            >&#8592;</button>

            <img id="cert-modal-img" src="" alt=""
                style="width:100%; max-height:420px; object-fit:contain; display:block; margin:auto;"
                onerror="this.style.display='none'; document.getElementById('cert-modal-fb').style.display='flex';"
            >
            <div id="cert-modal-fb" style="display:none; flex-direction:column; align-items:center; gap:8px; padding:50px 0; color:#9ca3af;">
                <i class="fa-regular fa-id-card" style="font-size:48px;"></i>
                <span style="font-size:12px;">Sertifikat tidak dapat dimuat</span>
            </div>

            <button id="cert-modal-next" onclick="certModalNav(1)" aria-label="Berikutnya"
                style="position:absolute; right:10px; top:50%; transform:translateY(-50%); z-index:2; width:36px; height:36px; border-radius:50%; background:rgba(255,255,255,0.9); border:1px solid #d1d5db; color:#374151; font-size:18px; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:background .15s;"
                onmouseover="this.style.background='#f9fafb'" onmouseout="this.style.background='rgba(255,255,255,0.9)'"
            >&#8594;</button>
        </div>

        <div style="text-align:center; width:100%; padding:0 4px;">
            <p id="cert-modal-name" style="font-size:14px; font-weight:700; color:#fff; margin:0 0 2px; text-shadow:0 1px 3px rgba(0,0,0,0.5);"></p>
            <p id="cert-modal-issuer" style="font-size:11px; color:#e5e7eb; margin:0; text-shadow:0 1px 2px rgba(0,0,0,0.4);"></p>
            <p id="cert-modal-counter" style="font-size:10px; color:#d1d5db; margin:4px 0 0;"></p>
        </div>

<div id="cert-modal-strip" style="display:flex; gap:6px; justify-content:center; flex-wrap:nowrap; width:100%; max-width:500px; overflow-x:auto; padding:4px 2px; scrollbar-width:none; -ms-overflow-style:none;"></div>
    </div>
</div>

<style>

/* ===== Grid responsif via CSS variables ===== */
.ct-scroll-row {
    --cols-per-view: 3; /* Menampilkan 3 kartu pada mobile */
}

@media (min-width: 480px) {
    .ct-scroll-row {
        --cols-per-view: 3.5;
    }
}

@media (min-width: 640px) {
    .ct-scroll-row {
        --cols-per-view: 4.2;
    }
}

@media (min-width: 768px) {
    .ct-scroll-row {
        --cols-per-view: 5; /* Tablet/Medium */
    }
}

@media (min-width: 1025px) {
    .ct-scroll-row {
        --cols-per-view: 6; /* Desktop/Large */
    }
}

.ct-tab-container::-webkit-scrollbar {
    display: none;
}

.ct-tab {
    padding: 6px 10px !important;
    font-size: 11px !important;
}

@media (min-width: 640px) {
    .ct-tab {
        padding: 6px 14px !important;
        font-size: 12px !important;
    }
}

/* ===== Reveal umum (heading, tab, section block) ===== */

.reveal-fade{
    opacity:0;
    transform:translateY(28px);
    transition: opacity .65s ease, transform .65s cubic-bezier(.16,1,.3,1);
}

.reveal-fade.is-visible{
    opacity:1;
    transform:translateY(0);
}

/* ===== Card sertifikat: pop-in stagger ===== */

.ct-card-pop{
    opacity:0;
    transform:translateY(18px) scale(.94);
    transition-property: opacity, transform, border-color, box-shadow;
    transition-duration:.55s, .55s, .2s, .2s;
    transition-timing-function: cubic-bezier(.34,1.56,.64,1);
}

.ct-section-block.is-visible .ct-card-pop{
    opacity:1;
    transform:translateY(0) scale(1);
}

/* ===== Tab aktif: transisi background lebih halus ===== */

.ct-tab{
    position:relative;
}

.ct-tab-count{
    transition: background .22s ease, color .22s ease;
}

/* ===== Konten section saat tab berganti: fade sesaat ===== */

.ct-tab-fade-out{
    opacity:0;
    transform:translateY(6px);
    transition: opacity .18s ease, transform .18s ease;
}

.ct-tab-fade-in{
    opacity:1;
    transform:translateY(0);
    transition: opacity .28s ease .05s, transform .28s ease .05s;
}

/* ===== Modal: scale + fade saat buka/tutup ===== */

#cert-modal{
    transition: background .25s ease;
}

#cert-modal-panel{
    opacity:0;
    transform:scale(.92) translateY(10px);
    transition: opacity .3s cubic-bezier(.16,1,.3,1), transform .3s cubic-bezier(.16,1,.3,1);
}

#cert-modal.is-open #cert-modal-panel{
    opacity:1;
    transform:scale(1) translateY(0);
}

/* ===== Strip thumbnail modal: highlight aktif transisi halus ===== */

#cert-modal-strip button{
    transition: opacity .2s ease, transform .15s ease;
}

#cert-modal-strip button:hover{
    transform:translateY(-2px);
}

</style>

<script>
    @php
        $typesMeta = [
            'sertifikasi' => ['label'=>'Sertifikasi','accent'=>'#4f46e5','bg'=>'#eef2ff','border'=>'#c7d2fe'],
            'pelatihan'   => ['label'=>'Pelatihan',  'accent'=>'#7c3aed','bg'=>'#f5f3ff','border'=>'#ddd6fe'],
            'penghargaan' => ['label'=>'Penghargaan','accent'=>'#b45309','bg'=>'#fffbeb','border'=>'#fde68a'],
        ];
        $certJson = array_map(function($c) use ($typesMeta) {
            $tm = $typesMeta[$c['type']];
            return [
                'name'        => $c['name'],
                'issuer'      => $c['issuer'],
                'year'        => $c['year'],
                'type'        => $c['type'],
                'typeLabel'   => $tm['label'],
                'typeAccent'  => $tm['accent'],
                'typeBg'      => $tm['bg'],
                'typeBorder'  => $tm['border'],
                'icon'        => $c['icon'],
                'src'         => $c['src'],
            ];
        }, $certs);
    @endphp
    var certData     = @json($certJson);
    var certModalIdx = 0;
    var certPoolIdx  = [];

    function ctScroll(rowId, dir) {
        var row = document.getElementById(rowId);
        if (!row) return;
        var cardW = row.querySelector('.ct-card');
        var step  = cardW ? (cardW.offsetWidth + 10) * 3 : 500;
        row.scrollBy({ left: dir * step, behavior: 'smooth' });
    }

    function ctSwitch(tab, btn) {
        document.querySelectorAll('.ct-tab').forEach(function(b) {
            b.style.background = 'transparent';
            b.style.color = '#6b7280';
            var cnt = b.querySelector('.ct-tab-count');
            if (cnt) { cnt.style.background = '#f3f4f6'; cnt.style.color = '#6b7280'; }
        });
        btn.style.background = '#eef2ff';
        btn.style.color = '#4338ca';
        var cnt = btn.querySelector('.ct-tab-count');
        if (cnt) { cnt.style.background = '#c7d2fe'; cnt.style.color = '#3730a3'; }

        var blocks = document.querySelectorAll('.ct-section-block');

        // ---- Fade out dulu, baru tampilkan blok baru ----
        blocks.forEach(function(b) {
            b.classList.add('ct-tab-fade-out');
        });

        setTimeout(function () {

            if (tab === 'all') {
                blocks.forEach(function(b){ b.style.display = 'block'; });
                document.getElementById('ct-info').textContent = 'Menampilkan semua ' + certData.length + ' sertifikat';
            } else {
                blocks.forEach(function(b){
                    b.style.display = b.dataset.section === tab ? 'block' : 'none';
                });
                var cnt2 = certData.filter(function(c){ return c.type === tab; }).length;
                document.getElementById('ct-info').textContent = 'Menampilkan ' + cnt2 + ' dari ' + certData.length + ' sertifikat';
            }

            // ---- Fade in blok yang tampil, dan replay pop-in kartunya ----
            blocks.forEach(function(b) {
                if (b.style.display !== 'none') {
                    b.classList.remove('ct-tab-fade-out');
                    b.classList.add('ct-tab-fade-in');
                    b.classList.remove('is-visible');

                    void b.offsetWidth; // reflow supaya animasi kartu bisa diulang

                    setTimeout(function () {
                        b.classList.add('is-visible');
                        b.classList.remove('ct-tab-fade-in');
                    }, 30);
                }
            });

        }, 180);
    }

    function openCertModal(idx) {
        var activeBtn = document.querySelector('.ct-tab[style*="#eef2ff"]');
        var tab = activeBtn ? activeBtn.dataset.tab : 'all';

        certPoolIdx = tab === 'all'
            ? certData.map(function(_, i){ return i; })
            : certData.map(function(c, i){ return c.type === tab ? i : -1; }).filter(function(i){ return i >= 0; });

        certModalIdx = certPoolIdx.indexOf(idx);
        if (certModalIdx < 0) certModalIdx = 0;

        renderCertModal();
        var modal = document.getElementById('cert-modal');
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';

        requestAnimationFrame(function () {
            modal.classList.add('is-open');
        });
    }

    function closeCertModal() {
        var modal = document.getElementById('cert-modal');
        modal.classList.remove('is-open');

        setTimeout(function () {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }, 250);
    }

    function certModalNav(dir) {
        certModalIdx = (certModalIdx + dir + certPoolIdx.length) % certPoolIdx.length;
        renderCertModal();
    }

    function renderCertModal() {
        var realIdx  = certPoolIdx[certModalIdx];
        var c        = certData[realIdx];
        var total    = certPoolIdx.length;

        var img      = document.getElementById('cert-modal-img');
        var fallback = document.getElementById('cert-modal-fb');
        img.src              = c.src;
        img.alt              = c.name;
        img.style.display    = 'block';
        fallback.style.display = 'none';

        document.getElementById('cert-modal-name').textContent   = c.name;
        document.getElementById('cert-modal-issuer').textContent = c.issuer;
        document.getElementById('cert-modal-counter').textContent = (certModalIdx + 1) + ' dari ' + total + ' sertifikat';

        document.getElementById('cert-modal-prev').style.opacity = total > 1 ? '1' : '0';
        document.getElementById('cert-modal-next').style.opacity = total > 1 ? '1' : '0';

        var strip = document.getElementById('cert-modal-strip');
        strip.innerHTML = '';
        certPoolIdx.forEach(function(ri, pi) {
            var cd  = certData[ri];
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.setAttribute('aria-label', cd.name);
            btn.style.cssText =
                'width:70px; height:52px; border-radius:6px; overflow:hidden; cursor:pointer; padding:2px; flex-shrink:0;' +
                'display:flex; align-items:center; justify-content:center; ' +
                'opacity:' + (pi === certModalIdx ? '1' : '0.5') + ';';

            var img2 = document.createElement('img');
            img2.src = cd.src;
            img2.alt = cd.name;
            img2.style.cssText = 'width:100%; height:100%; object-fit:contain; display:block;';
            img2.onerror = function() {
                this.style.display = 'none';
                var fb = document.createElement('i');
                fb.className = 'fa-solid ' + cd.icon;
                fb.style.cssText = 'font-size:13px; color:' + cd.typeAccent + '; opacity:.8;';
                this.parentElement.appendChild(fb);
            };
            btn.appendChild(img2);
            btn.addEventListener('click', function() { certModalIdx = pi; renderCertModal(); });
            strip.appendChild(btn);
        });

        var activeBtn = strip.children[certModalIdx];
        if (activeBtn) activeBtn.scrollIntoView({ inline: 'center', behavior: 'smooth', block: 'nearest' });
    }

    document.addEventListener('keydown', function(e) {
        if (document.getElementById('cert-modal').style.display !== 'flex') return;
        if (e.key === 'Escape')     closeCertModal();
        if (e.key === 'ArrowLeft')  certModalNav(-1);
        if (e.key === 'ArrowRight') certModalNav(1);
    });

    document.getElementById('ct-info').textContent = 'Menampilkan semua ' + certData.length + ' sertifikat';

    // ================= ANIMASI SCROLL (REPEATABLE) =================
    (function () {

        var section = document.getElementById('sertifikat');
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
        }, { threshold: 0.1 });

        revealEls.forEach(function (el) { observer.observe(el); });

    })();
</script>