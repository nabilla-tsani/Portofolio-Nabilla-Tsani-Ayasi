@extends('layouts.app')

@section('content')

@include('sections.navbar')

<section class="py-20 px-4 md:px-8 lg:px-20 overflow-hidden">
    <div class="max-w-6xl mx-auto">

        {{-- Header --}}
        <div class="text-center mb-12">
            <span class="tracking-[0.2em] uppercase text-xs font-bold" style="color:#a5b4fc;">Project's</span>
            <h2 class="text-3xl font-bold text-white mt-2">Sistem &amp; Data</h2>
            <p class="mt-2 text-sm" style="color:#94a3b8;">Kumpulan Proyek Data &amp; Sistem yang telah dirancang &amp; dikembangkan</p>
        </div>

        @php
        $projects = [
            [
                'title'    => 'HMIF Inventory System Analysis & Design',
                'tagline'  => 'Systems Analysis and Design Course Project - Inventory Management System Design',
                'desc'     => 'Perancangan sistem informasi untuk mengelola proses peminjaman dan pengembalian inventaris HMIF secara terstruktur. Proyek mencakup analisis kebutuhan sistem, pemodelan proses bisnis, perancangan basis data, serta desain antarmuka pengguna.',
                'images'   => [
                    'images/project/ads1.png',
                    'images/project/ads2.png',
                    'images/project/ads3.png',
                    'images/project/ads4.png',
                    'images/project/ads5.png',
                    'images/project/ads6.png',
                ],
                'icon'     => 'fa-diagram-project',
                'accent'   => '#3b82f6',
                'accentBg' => 'rgba(59,130,246,0.15)',
                'accentBd' => 'rgba(59,130,246,0.30)',
                'label'    => 'System Design',
                'roles'    => [
                    'System Analyst',
                    'Database Designer',
                    'UI Designer',
                ],
                'techs'    => [
                    'Context Diagram',
                    'Data Flow Diagram (DFD)',
                    'Database Design',
                    'UI/UX Design',
                ],
                'tools'    => [
                    'Draw.io',
                    'Microsoft Word',
                    'Google Docs',
                ],
                'github'   => 'https://drive.google.com/drive/folders/1NwRnc6GPKE_jSeobIB93xlAhzGR1Z6RN',
            ],
            [
                'title'    => 'Course Recommendation Decision Support System',
                'tagline'  => 'Decision Support Systems Course Project - Decision Support System Using Profile Matching',
                'desc'     => 'Sistem Pendukung Keputusan (SPK) berbasis web yang membantu mahasiswa menentukan mata kuliah pilihan sesuai minat dan kemampuan menggunakan metode Profile Matching. Sistem melakukan proses pembobotan dan perankingan alternatif untuk menghasilkan rekomendasi mata kuliah yang sesuai.',
                'images'   => [
                    'images/project/spk1.png',
                    'images/project/spk2.png',
                    'images/project/spk3.png',
                    'images/project/spk4.png',
                    'images/project/spk5.png',
                    'images/project/spk6.png',
                    'images/project/spk7.png',
                ],
                'icon'     => 'fa-scale-balanced',
                'accent'   => '#0ea5e9',
                'accentBg' => 'rgba(14,165,233,0.15)',
                'accentBd' => 'rgba(14,165,233,0.30)',
                'label'    => 'Decision Support System',
                'roles'    => [
                    'Frontend Developer',
                    'UI Designer',
                ],
                'techs'    => [
                    'Profile Matching',
                    'PHP',
                    'MySQL',
                    'HTML',
                    'CSS',
                ],
                'tools'    => [
                    'Visual Studio Code',
                    'XAMPP',
                    'phpMyAdmin',
                    'Browser',
                ],
            ],
            [
                'title'    => 'Performance Comparison of Naive Bayes with Bayesian Boosting, KNN with Min-Max Scaling, and Tuned Random Forest for Accurate BMI Classification',
                'tagline'  => 'Data Mining Course Project - BMI Classification',
                'desc'     => 'Proyek data mining yang membandingkan performa algoritma Naive Bayes dengan Bayesian Boosting, KNN dengan Min-Max Scaling, dan Tuned Random Forest untuk klasifikasi BMI berdasarkan data antropometri. Evaluasi dilakukan menggunakan metrik accuracy, precision, recall, dan F1-score. Proyek ini berhasil lolos ke tahap final Program Kreativitas Mahasiswa Fakultas Teknik Unsoed pada kategori PKM-AI dan GFT.',
                'images'   => [
                    'images/project/datmin1.png',
                    'images/project/datmin2.png',
                    'images/project/datmin3.png',
                    'images/project/datmin4.png',
                    'images/project/datmin5.png',
                    'images/project/datmin6.png',
                    'images/project/datmin7.png',
                    'images/project/datmin8.png',
                    'images/project/datmin9.png',
                ],
                'icon'     => 'fa-chart-line',
                'accent'   => '#14b8a6',
                'accentBg' => 'rgba(20,184,166,0.15)',
                'accentBd' => 'rgba(20,184,166,0.30)',
                'label'    => 'Data Mining',
                'roles'    => [
                    'Data Mining Analyst',
                    'Machine Learning Analyst',
                    'Data Analyst',
                ],
                'techs'    => [
                    'RapidMiner',
                    'Naive Bayes',
                    'Bayesian Boosting',
                    'KNN',
                    'Min-Max Scaling',
                    'Random Forest',
                ],
                'tools'    => [
                    'RapidMiner',
                    'Microsoft Excel',
                    'Google Docs',
                    'Canva',
                ],
                'github'   => 'https://drive.google.com/file/d/1jm7wV7XLbbicArc1rTcZSZXPIG5DT8Pl/view',
            ],
            [
                'title'    => 'Evaluasi Kualitas Fungsional Dan Pengalaman Pengguna Aplikasi Spotify Dalam Pemutaran Musik Berdasarkan Iso 25010 Dan Metode User Acceptance Testing (UAT)',
                'tagline'  => 'Software Quality Testing Course Project - Using ISO 25010 & UAT',
                'desc'     => 'Proyek evaluasi kualitas perangkat lunak aplikasi Spotify berdasarkan standar ISO 25010 dan metode User Acceptance Testing (UAT). Evaluasi difokuskan pada karakteristik functional suitability, usability, dan reliability untuk menilai kualitas fungsional serta pengalaman pengguna dalam menggunakan fitur pemutaran musik.',
                'images'   => [
                    'images/project/ukpl1.png',
                    'images/project/ukpl2.png',
                    'images/project/ukpl3.png',
                    'images/project/ukpl4.png',
                    'images/project/ukpl5.png',
                    'images/project/ukpl6.png',
                    'images/project/ukpl7.png',
                ],
                'icon'     => 'fa-clipboard-check',
                'accent'   => '#10b981',
                'accentBg' => 'rgba(16,185,129,0.15)',
                'accentBd' => 'rgba(16,185,129,0.30)',
                'label'    => 'Software Quality Assurance',
                'roles'    => [
                    'Software Quality Assurance (QA)',
                    'Software Tester',
                    'Quality Analyst',
                ],
                'techs'    => [
                    'ISO 25010',
                    'User Acceptance Testing (UAT)',
                ],
                'tools'    => [
                    'Google Forms',
                    'Microsoft Office',
                ],
            ],
            [
                'title'    => 'SIMASBA Project Planning',
                'tagline'  => 'IT Project Management & Planning',
                'desc'     => 'Proposal perencanaan pengembangan Sistem Informasi Manajemen Bangunan dan Gedung (SIMASBA) berbasis website untuk PT KAI DAOP V Purwokerto. Proyek mencakup analisis kebutuhan, penyusunan ruang lingkup proyek, Work Breakdown Structure (WBS), Gantt Chart, estimasi anggaran, serta manajemen risiko sesuai prinsip manajemen proyek teknologi informasi.',
                'images'   => [
                    'images/project/mpi1.png',
                    'images/project/mpi2.png',
                    'images/project/mpi3.png',
                    'images/project/smb1.png',
                    'images/project/smb3.png',
                    'images/project/smb5.png',
                    'images/project/mpi4.png',
                    'images/project/mpi5.png',

                ],
                'icon'     => 'fa-list-check',
                'accent'   => '#f59e0b',
                'accentBg' => 'rgba(245,158,11,0.15)',
                'accentBd' => 'rgba(245,158,11,0.30)',
                'label'    => 'Project Management',
                'roles'    => [
                    'Project Planner',
                    'System Analyst',
                    'Project Management Analyst',
                ],
                'techs'    => [
                    'Project Planning',
                    'Work Breakdown Structure (WBS)',
                    'Gantt Chart',
                    'Requirements Analysis',
                ],
                'tools'    => [
                    'Microsoft Project',
                    'ProjectLibre',
                    'Microsoft Office',
                    'Google Drive',
                ],
            ],
            [
                'title'    => 'Floral UI Template Copyright Submission',
                'tagline'  => 'IT Law and Ethics Course Project',
                'desc'     => 'Pengajuan Hak Kekayaan Intelektual (HKI) atas template antarmuka (UI) bertema floral untuk website undangan digital Diikatjanji. Proyek mencakup penyusunan dokumentasi, validasi desain, persiapan administrasi pengajuan, serta redesain elemen visual agar memenuhi ketentuan hak cipta dan bebas dari pelanggaran lisensi.',
                'images'   => [
                    'images/project/hki1.png',
                    'images/project/hki2.png',
                ],
                'icon'     => 'fa-copyright',
                'accent'   => '#a855f7',
                'accentBg' => 'rgba(168,85,247,0.15)',
                'accentBd' => 'rgba(168,85,247,0.30)',
                'label'    => 'Intellectual Property',
                'roles'    => [
                    'UI Designer',
                    'IP Documentation Specialist',
                    'Copyright Compliance Reviewer',
                ],
                'techs'    => [
                    'Intellectual Property (IP)',
                ],
                'tools'    => [
                    'Canva',
                    'Website DJKI',
                ],
            ],
        ];
        @endphp

        {{-- Project List --}}
        <div style="display:flex; flex-direction:column; gap:40px;">

            @foreach($projects as $i => $p)
            @php $pid = 'proj-' . $i; $totalImgs = count($p['images']); @endphp
            <div
                id="{{ $pid }}-card"
                style="
                    position:relative;
                    border-radius:24px;
                    border:1px solid rgba(255,255,255,0.1);
                    background: linear-gradient(145deg, rgba(30,41,59,0.7), rgba(15,23,42,0.5));
                    backdrop-filter: blur(12px);
                    -webkit-backdrop-filter: blur(12px);
                    overflow:hidden;
                    transition: border-color 0.3s ease;
                "
                onmouseenter="pauseSlideshow('{{ $pid }}')"
                onmouseleave="resumeSlideshow('{{ $pid }}')"
            >
                {{-- Glow blob --}}
                <div style="position:absolute; top:-40px; {{ $i % 2 === 0 ? 'right:-40px' : 'left:-40px' }}; width:180px; height:180px; border-radius:50%; background:{{ $p['accent'] }}; opacity:.12; filter:blur(50px); pointer-events:none;"></div>

                <div class="project-grid-container">

                    {{-- Kiri: Preview --}}
                    <div
                        style="padding:18px; background:linear-gradient(135deg,#0f172a,#111827); display:flex; flex-direction:column; gap:12px; position:relative;"
                        onkeydown="handleKey(event, '{{ $pid }}', {{ $totalImgs }})"
                        tabindex="0"
                    >
                        {{-- Preview Utama --}}
                        <div style="position:relative; width:100%; aspect-ratio:217/100; overflow:hidden; background:#0f172a; border-radius:6px; display:flex; align-items:center; justify-content:center;">
                            <img
                                id="{{ $pid }}-main"
                                src="{{ asset($p['images'][0]) }}"
                                alt="{{ $p['title'] }}"
                                style="width:100%; height:100%; object-fit:contain; display:block; transition:opacity 0.25s ease;"
                            >

                            {{-- Tombol Prev --}}
                            <button
                                onclick="stepPreview('{{ $pid }}', {{ $totalImgs }}, -1)"
                                style="position:absolute; left:6px; top:50%; transform:translateY(-50%); width:28px; height:28px; border-radius:50%; background:rgba(0,0,0,0.45); border:1px solid rgba(255,255,255,0.15); color:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; font-size:12px; opacity:0; transition:opacity 0.2s;"
                                id="{{ $pid }}-btn-prev"
                            ><i class="fa-solid fa-chevron-left"></i></button>

                            {{-- Tombol Next --}}
                            <button
                                onclick="stepPreview('{{ $pid }}', {{ $totalImgs }}, 1)"
                                style="position:absolute; right:6px; top:50%; transform:translateY(-50%); width:28px; height:28px; border-radius:50%; background:rgba(0,0,0,0.45); border:1px solid rgba(255,255,255,0.15); color:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; font-size:12px; opacity:0; transition:opacity 0.2s;"
                                id="{{ $pid }}-btn-next"
                            ><i class="fa-solid fa-chevron-right"></i></button>

                            {{-- Counter --}}
                            <div
                                id="{{ $pid }}-counter"
                                style="position:absolute; bottom:6px; right:8px; font-size:10px; font-weight:600; color:rgba(255,255,255,0.7); background:rgba(0,0,0,0.4); padding:2px 7px; border-radius:10px; pointer-events:none;"
                            >1 / {{ $totalImgs }}</div>

                            {{-- Progress bar --}}
                            <div style="position:absolute; bottom:0; left:0; width:100%; height:2px; background:rgba(255,255,255,0.08); border-radius:0 0 6px 6px;">
                                <div
                                    id="{{ $pid }}-progress"
                                    style="height:100%; width:0%; background:{{ $p['accent'] }}; border-radius:inherit; transition:width 0.1s linear;"
                                ></div>
                            </div>
                        </div>

                        {{-- Hover overlay untuk show button --}}
                        <style>
                            #{{ $pid }}-card:hover #{{ $pid }}-btn-prev,
                            #{{ $pid }}-card:hover #{{ $pid }}-btn-next { opacity: 1 !important; }
                        </style>

                        {{-- Thumbnails --}}
                        @php $thumbs = $p['images']; @endphp
                        <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:4px;">
                            @foreach($thumbs as $idx => $img)
                            <div
                                id="{{ $pid }}-thumb-{{ $idx }}"
                                onclick="switchPreview('{{ $pid }}', '{{ asset($img) }}', {{ $idx }}, {{ $totalImgs - 1 }}, '{{ $p['accent'] }}', {{ $totalImgs }})"
                                style="
                                    width:100%;
                                    aspect-ratio:16/9;
                                    overflow:hidden;
                                    background:#111827;
                                    border-radius:4px;
                                    cursor:pointer;
                                    border:2px solid {{ $idx === 0 ? $p['accent'] : 'transparent' }};
                                    box-sizing:border-box;
                                    transition:border-color 0.15s ease, opacity 0.15s ease;
                                    opacity:{{ $idx === 0 ? '1' : '0.55' }};
                                "
                                onmouseover="if(document.getElementById('{{ $pid }}-active').value != '{{ $idx }}') this.style.opacity='0.85';"
                                onmouseout="if(document.getElementById('{{ $pid }}-active').value != '{{ $idx }}') this.style.opacity='0.55';"
                            >
                                <img src="{{ asset($img) }}" alt="screenshot {{ $idx + 1 }}" style="width:100%; height:100%; object-fit:contain; display:block; pointer-events:none; background:#0f172a;">
                            </div>
                            @endforeach
                        </div>

                        <input type="hidden" id="{{ $pid }}-active" value="0">
                        <input type="hidden" id="{{ $pid }}-total" value="{{ $totalImgs }}">
                        <input type="hidden" id="{{ $pid }}-accent" value="{{ $p['accent'] }}">
                        <input type="hidden" id="{{ $pid }}-paused" value="0">
                        {{-- Store image URLs as data --}}
                        <div id="{{ $pid }}-images" style="display:none;">
                            @foreach($p['images'] as $img)
                            <span>{{ asset($img) }}</span>
                            @endforeach
                        </div>
                    </div>

                    {{-- Kanan: Info --}}
                    <div class="project-info-container">

                        {{-- Icon + Title --}}
                        <div style="display:flex; align-items:flex-start; gap:12px; margin-bottom:10px;">
                            <div style="width:36px; height:36px; border-radius:10px; flex-shrink:0; display:flex; align-items:center; justify-content:center; background:{{ $p['accentBg'] }}; border:1px solid {{ $p['accentBd'] }}; margin-top:2px;">
                                <i class="fa-solid {{ $p['icon'] }}" style="font-size:14px; color:{{ $p['accent'] }};"></i>
                            </div>
                            <div>
                                <h3 style="font-size:17px; font-weight:700; color:#f1f5f9; margin:0 0 4px; line-height:1.3;">{{ $p['title'] }}</h3>
                                <p style="font-size:12px; color:{{ $p['accent'] }}; margin:0; font-weight:500; line-height:1.4;">{{ $p['tagline'] }}</p>

                                {{-- GitHub & YouTube --}}
                                @if(!empty($p['github']) || !empty($p['youtube']))
                                <div style="display:flex; gap:8px; margin-top:10px; align-items:center;">
                                    @if(!empty($p['github']))
                                    <a href="{{ $p['github'] }}" target="_blank" rel="noopener noreferrer"
                                        style="
                                            display:inline-flex;
                                            align-items:center;
                                            gap:6px;
                                            padding:4px 10px;
                                            border-radius:6px;
                                            background:rgba(255,255,255,0.06);
                                            border:1px solid rgba(255,255,255,0.12);
                                            text-decoration:none;
                                            transition:all .25s ease;
                                        "
                                        onmouseover="
                                            this.style.background='rgba(255,255,255,0.14)';
                                            this.style.borderColor='rgba(255,255,255,0.28)';
                                            this.style.transform='translateY(-2px)';
                                            this.style.boxShadow='0 8px 18px rgba(0,0,0,.25)';
                                            this.querySelector('i').style.color='#ffffff';
                                            this.querySelector('span').style.color='#ffffff';
                                        "
                                        onmouseout="
                                            this.style.background='rgba(255,255,255,0.06)';
                                            this.style.borderColor='rgba(255,255,255,0.12)';
                                            this.style.transform='translateY(0)';
                                            this.style.boxShadow='none';
                                            this.querySelector('i').style.color='#cbd5e1';
                                            this.querySelector('span').style.color='#cbd5e1';
                                        "
                                    >
                                        <i class="fa-brands fa-google-drive"
                                        style="font-size:13px; color:#cbd5e1; transition:.25s;"></i>

                                        <span
                                            style="font-size:10px; font-weight:600; color:#cbd5e1; transition:.25s;">
                                            Google Drive
                                        </span>
                                    </a>
                                    @endif
                                    @if(!empty($p['youtube']))
                                    <a href="{{ $p['youtube'] }}" target="_blank" rel="noopener noreferrer"
                                        style="
                                            display:inline-flex;
                                            align-items:center;
                                            gap:6px;
                                            padding:4px 10px;
                                            border-radius:6px;
                                            background:rgba(239,68,68,0.08);
                                            border:1px solid rgba(239,68,68,0.22);
                                            text-decoration:none;
                                            transition:all .25s ease;
                                        "
                                        onmouseover="
                                            this.style.background='#ef4444';
                                            this.style.borderColor='#ef4444';
                                            this.style.transform='translateY(-2px)';
                                            this.style.boxShadow='0 8px 18px rgba(239,68,68,.35)';
                                            this.querySelector('i').style.color='#ffffff';
                                            this.querySelector('span').style.color='#ffffff';
                                        "
                                        onmouseout="
                                            this.style.background='rgba(239,68,68,0.08)';
                                            this.style.borderColor='rgba(239,68,68,0.22)';
                                            this.style.transform='translateY(0)';
                                            this.style.boxShadow='none';
                                            this.querySelector('i').style.color='#f87171';
                                            this.querySelector('span').style.color='#f87171';
                                        "
                                    >
                                        <i class="fa-brands fa-youtube"
                                        style="font-size:13px; color:#f87171; transition:.25s;"></i>

                                        <span
                                            style="font-size:10px; font-weight:600; color:#f87171; transition:.25s;">
                                            YouTube
                                        </span>
                                    </a>
                                    @endif
                                </div>
                                @endif
                            </div>
                        </div>

                        {{-- Divider --}}
                        <div style="height:1px; background:rgba(255,255,255,0.07); margin:4px 0 14px;"></div>

                        {{-- Deskripsi --}}
                        <p style="font-size:12px; color:#94a3b8; line-height:1.7; margin:0 0 16px;">{{ $p['desc'] }}</p>

                        {{-- Peran --}}
                        <div style="margin-bottom:14px;">
                            <div style="display:flex; align-items:center; gap:8px; margin-bottom:7px;">
                                <i class="fa-solid fa-user-tie" style="font-size:11px; color:{{ $p['accent'] }};"></i>
                                <span style="font-size:11px; color:#cbd5e1; font-weight:600;">Peran</span>
                            </div>
                            <div style="display:flex; flex-wrap:wrap; gap:6px;">
                                @foreach($p['roles'] as $role)
                                <span style="padding:3px 10px; border-radius:20px; font-size:10px; font-weight:600; background:{{ $p['accentBg'] }}; color:{{ $p['accent'] }}; border:1px solid {{ $p['accentBd'] }};">{{ $role }}</span>
                                @endforeach
                            </div>
                        </div>

                        {{-- Teknologi --}}
                        <div style="margin-bottom:12px;">
                            <div style="display:flex; align-items:center; gap:6px; margin-bottom:7px;">
                                <i class="fa-solid fa-code" style="font-size:10px; color:#64748b;"></i>
                                <span style="font-size:10px; color:#64748b; font-weight:600; text-transform:uppercase; letter-spacing:0.07em;">Teknologi</span>
                            </div>
                            <div style="display:flex; flex-wrap:wrap; gap:5px;">
                                @foreach($p['techs'] as $tech)
                                <span style="padding:3px 9px; border-radius:5px; font-size:10px; font-weight:600; letter-spacing:0.04em; background:{{ $p['accentBg'] }}; color:{{ $p['accent'] }}; border:1px solid {{ $p['accentBd'] }};">{{ $tech }}</span>
                                @endforeach
                            </div>
                        </div>

                        {{-- Tools --}}
                        <div style="margin-bottom:20px;">
                            <div style="display:flex; align-items:center; gap:6px; margin-bottom:7px;">
                                <i class="fa-solid fa-wrench" style="font-size:10px; color:#64748b;"></i>
                                <span style="font-size:10px; color:#64748b; font-weight:600; text-transform:uppercase; letter-spacing:0.07em;">Tools</span>
                            </div>
                            <div style="display:flex; flex-wrap:wrap; gap:5px;">
                                @foreach($p['tools'] as $tool)
                                <span style="padding:3px 9px; border-radius:5px; font-size:10px; font-weight:500; background:rgba(255,255,255,0.05); color:#94a3b8; border:1px solid rgba(255,255,255,0.1);">{{ $tool }}</span>
                                @endforeach
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            @endforeach

        </div>
    </div>
</section>

<style>
    /* ===== Responsive Project Layout (Flex on Mobile, Grid on Desktop) ===== */
    .project-grid-container {
        display: flex;
        flex-direction: column;
    }

    @media (min-width: 768px) {
        .project-grid-container {
            display: grid;
            grid-template-columns: minmax(300px, 380px) 1fr;
            align-items: stretch;
        }
    }

    .project-info-container {
        padding: 24px 20px;
        display: flex;
        flex-direction: column;
        border-top: 1px solid rgba(255, 255, 255, 0.07);
    }

    @media (min-width: 768px) {
        .project-info-container {
            padding: 28px 28px 24px;
            border-top: none;
            border-left: 1px solid rgba(255, 255, 255, 0.07);
        }
    }
</style>

<script>
var slideshowTimers  = {};
var progressTimers   = {};
var progressValues   = {};
var SLIDE_DURATION   = 3000;
var PROGRESS_TICK    = 50;

function getImages(pid) {
    var spans = document.querySelectorAll('#' + pid + '-images span');
    var imgs = [];
    spans.forEach(function(s) { imgs.push(s.textContent.trim()); });
    return imgs;
}

function switchPreview(pid, imgSrc, activeIdx, lastIdx, accent, total) {
    var mainImg     = document.getElementById(pid + '-main');
    var activeInput = document.getElementById(pid + '-active');
    var counter     = document.getElementById(pid + '-counter');

    mainImg.style.opacity = '0';
    setTimeout(function() {
        mainImg.src = imgSrc;
        mainImg.style.opacity = '1';
    }, 150);

    var tot = total || parseInt(document.getElementById(pid + '-total').value);
    for (var i = 0; i < tot; i++) {
        var thumb = document.getElementById(pid + '-thumb-' + i);
        if (!thumb) continue;
        var ac = document.getElementById(pid + '-accent').value;
        if (i === activeIdx) {
            thumb.style.borderColor = ac;
            thumb.style.opacity = '1';
        } else {
            thumb.style.borderColor = 'transparent';
            thumb.style.opacity = '0.55';
        }
    }

    activeInput.value = activeIdx;
    if (counter) counter.textContent = (activeIdx + 1) + ' / ' + tot;
    resetProgress(pid);
}

function stepPreview(pid, total, dir) {
    var current = parseInt(document.getElementById(pid + '-active').value);
    var next    = (current + dir + total) % total;
    var imgs    = getImages(pid);
    var accent  = document.getElementById(pid + '-accent').value;
    switchPreview(pid, imgs[next], next, total - 1, accent, total);
}

function resetProgress(pid) {
    clearInterval(progressTimers[pid]);
    progressValues[pid] = 0;
    var bar = document.getElementById(pid + '-progress');
    if (bar) bar.style.width = '0%';

    var paused = document.getElementById(pid + '-paused');
    if (paused && paused.value === '1') return;

    progressTimers[pid] = setInterval(function() {
        progressValues[pid] += (PROGRESS_TICK / SLIDE_DURATION) * 100;
        if (progressValues[pid] >= 100) progressValues[pid] = 100;
        var b = document.getElementById(pid + '-progress');
        if (b) b.style.width = progressValues[pid] + '%';
    }, PROGRESS_TICK);
}

function startSlideshow(pid) {
    clearInterval(slideshowTimers[pid]);
    var total = parseInt(document.getElementById(pid + '-total').value);
    resetProgress(pid);
    slideshowTimers[pid] = setInterval(function() {
        var paused = document.getElementById(pid + '-paused');
        if (paused && paused.value === '1') return;
        stepPreview(pid, total, 1);
    }, SLIDE_DURATION);
}

function pauseSlideshow(pid) {
    var paused = document.getElementById(pid + '-paused');
    if (paused) paused.value = '1';
    clearInterval(progressTimers[pid]);
}

function resumeSlideshow(pid) {
    var paused = document.getElementById(pid + '-paused');
    if (paused) paused.value = '0';
    resetProgress(pid);
}

function handleKey(e, pid, total) {
    if (e.key === 'ArrowLeft')  { e.preventDefault(); stepPreview(pid, total, -1); }
    if (e.key === 'ArrowRight') { e.preventDefault(); stepPreview(pid, total,  1); }
}

// Intersection Observer: mulai slideshow hanya saat card terlihat di viewport
document.addEventListener('DOMContentLoaded', function() {
    var pids = [
        @foreach($projects as $i => $p)
        'proj-{{ $i }}',
        @endforeach
    ];

    var observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            var pid = entry.target.id.replace('-card', '');
            if (entry.isIntersecting) {
                startSlideshow(pid);
            } else {
                clearInterval(slideshowTimers[pid]);
                clearInterval(progressTimers[pid]);
                var paused = document.getElementById(pid + '-paused');
                if (paused) paused.value = '0';
                var bar = document.getElementById(pid + '-progress');
                if (bar) bar.style.width = '0%';
            }
        });
    }, { threshold: 0.3 });

    pids.forEach(function(pid) {
        var card = document.getElementById(pid + '-card');
        if (card) observer.observe(card);
    });
});
</script>

@include('sections.footer')

@endsection