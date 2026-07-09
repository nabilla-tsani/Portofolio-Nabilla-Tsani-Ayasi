@extends('layouts.app')

@section('content')

@include('sections.navbar')

<section class="py-20 px-4 md:px-8 lg:px-20 overflow-hidden">
    <div class="max-w-6xl mx-auto">

        {{-- Header --}}
        <div class="text-center mb-12 reveal-fade" data-reveal>
            <span class="tracking-[0.2em] uppercase text-xs font-bold" style="color:#a5b4fc;">Project's</span>
            <h2 class="text-3xl font-bold text-white mt-2">Web &amp; Mobile Development</h2>
            <p class="mt-2 text-sm" style="color:#94a3b8;">Koleksi aplikasi web dan mobile yang telah dirancang &amp; dikembangkan</p>
        </div>

        @php
        $projects = [
            [
                'title'    => 'AI-Powered Project Management System',
                'tagline'  => 'Web-Based Project Management with RAG AI Assistant',
                'desc'     => 'Sistem manajemen proyek berbasis web dengan AI Assistant berbasis Retrieval-Augmented Generation (RAG) menggunakan Gemini API untuk monitoring proyek, manajemen tugas, serta otomatisasi pembuatan proposal dan laporan berbasis data real-time.',
                'images'   => [
                    'images/project/ai1.png',
                    'images/project/ai2.png',
                    'images/project/ai3.png',
                    'images/project/ai4.png',
                    'images/project/ai5.png',
                    'images/project/ai6.png',
                    'images/project/ai7.png',
                    'images/project/ai8.png',
                ],
                'icon'     => 'fa-layer-group',
                'accent'   => '#c084fc',
                'accentBg' => 'rgba(192,132,252,0.15)',
                'accentBd' => 'rgba(192,132,252,0.3)',
                'label'    => 'AI Project',
                'roles'    => ['System Analyst','Full Stack Developer','AI Engineer (RAG)','Software Tester'],
                'techs'    => ['Laravel (TALL Stack)','PostgreSQL','Gemini API (RAG)'],
                'tools'    => ['VS Code','pgAdmin 4','Laragon','Microsoft Office','GitHub'],
            ],
            [
                'title'    => 'Natari Shoes Company Website',
                'tagline'  => 'Web Design Course Project - Company Profile & Product Showcase Website',
                'desc'     => 'Website company profile yang menampilkan informasi perusahaan, katalog produk sepatu, dan artikel blog dengan konten dinamis yang terintegrasi dengan database internal.',
                'images'   => [
                    'images/project/natari1.png',
                    'images/project/natari2.png',
                    'images/project/natari3.png',
                    'images/project/natari4.png',
                    'images/project/natari5.png',
                ],
                'icon'     => 'fa-shoe-prints',
                'accent'   => '#ef4444',
                'accentBg' => 'rgba(239,68,68,0.15)',
                'accentBd' => 'rgba(239,68,68,0.3)',
                'label'    => 'Company Website',
                'roles'    => ['Frontend Developer','UI Designer','Web Developer'],
                'techs'    => ['HTML','CSS','PHP','MySQL'],
                'tools'    => ['VS Code','XAMPP','phpMyAdmin','Browser'],
            ],
            [
                'title'    => 'Getter Glow',
                'tagline'  => 'Web Programming Course Project - Makeup Product Review Platform',
                'desc'     => 'Platform berbasis web yang menyediakan ulasan, rating, dan informasi produk makeup dari berbagai merek untuk membantu pengguna menemukan rekomendasi kecantikan yang sesuai melalui antarmuka yang responsif dan mudah digunakan.',
                'images'   => [
                    'images/project/gg1.png',
                    'images/project/gg2.png',
                    'images/project/gg3.png',
                    'images/project/gg4.png',
                    'images/project/gg5.png',
                    'images/project/gg6.png',
                    'images/project/gg7.png',
                    'images/project/gg8.png',
                    'images/project/gg9.png',
                ],
                'icon'     => 'fa-star-half-stroke',
                'accent'   => '#ec4899',
                'accentBg' => 'rgba(236,72,153,0.15)',
                'accentBd' => 'rgba(236,72,153,0.3)',
                'label'    => 'Web Application',
                'roles'    => ['Frontend Developer','Backend Developer','UI Designer'],
                'techs'    => ['HTML','CSS','JavaScript','PHP','MySQL'],
                'tools'    => ['VS Code','XAMPP','phpMyAdmin','Browser'],
            ],
            [
                'title'    => 'Beauty and the Beast',
                'tagline'  => 'Web Programming Course Project - Aesthetic CRUD Website',
                'desc'     => 'Website CRUD sederhana yang dikembangkan sebagai proyek praktikum Pemrograman Web Dasar, dengan fokus pada implementasi operasi Create, Read, Update, Delete (CRUD) serta desain antarmuka yang estetis, responsif, dan user-friendly.',
                'images'   => [
                    'images/project/btb1.png',
                    'images/project/btb2.png',
                    'images/project/btb3.png',
                    'images/project/btb4.png',
                    'images/project/btb5.png',
                    'images/project/btb6.png',
                ],
                'icon'     => 'fa-wand-magic-sparkles',
                'accent'   => '#f59e0b',
                'accentBg' => 'rgba(245,158,11,0.15)',
                'accentBd' => 'rgba(245,158,11,0.3)',
                'roles'    => ['Frontend Developer'],
                'techs'    => ['HTML','CSS','JavaScript'],
                'tools'    => ['Visual Studio Code','Figma','XAMPP','phpMyAdmin'],
            ],
            [
                'title'    => 'FlickTalks',
                'tagline'  => 'Web Programming Course Project - Interactive Movie Review Platform',
                'desc'     => 'Platform ulasan film berbasis web yang memungkinkan pengguna membaca, menulis, dan mengeksplorasi review serta rating film. Website dilengkapi fitur detail film, komentar, pencarian, dan pengelolaan data menggunakan pendekatan full-stack.',
                'images'   => [
                    'images/project/ft1.png',
                    'images/project/ft2.png',
                    'images/project/ft3.png',
                    'images/project/ft4.png',
                    'images/project/ft5.png',
                    'images/project/ft6.png',
                    'images/project/ft7.png',
                    'images/project/ft8.png',
                    'images/project/ft9.png',
                ],
                'icon'     => 'fa-film',
                'accent'   => '#60A5FA',
                'accentBg' => 'rgba(96,165,250,0.15)',
                'accentBd' => 'rgba(96,165,250,0.3)',
                'label'    => 'Full Stack Project',
                'roles'    => ['Full Stack Developer'],
                'techs'    => ['Laravel 11','PHP','MySQL','HTML','CSS','JavaScript','Bootstrap'],
                'tools'    => ['Visual Studio Code','GitHub','XAMPP','phpMyAdmin','Browser'],
                'github'   => 'https://github.com/nabillatsani/Project-FlickTalks',
            ],
            [
                'title'    => 'Soedmarket',
                'tagline'  => 'Mobile Programming Course Project - Android Social Marketplace Application',
                'desc'     => 'Aplikasi media sosial berbasis Android untuk komunitas Universitas Jenderal Soedirman yang memungkinkan pengguna mempromosikan produk melalui feed, memberikan like, komentar, dan mengirim pesan langsung (DM) sebagai sarana promosi dan interaksi tanpa fitur transaksi dalam aplikasi.',
                'images'   => [
                    'images/project/sm1.png',
                    'images/project/sm2.png',
                    'images/project/sm3.png',
                    'images/project/sm4.png',
                    'images/project/sm5.png',
                    'images/project/sm6.png',
                    'images/project/sm7.png',
                    'images/project/sm8.png',
                ],
                'icon'     => 'fa-mobile-screen-button',
                'accent'   => '#f59e0b',
                'accentBg' => 'rgba(245,158,11,0.15)',
                'accentBd' => 'rgba(245,158,11,0.3)',
                'label'    => 'Mobile Application',
                'roles'    => ['Mobile Developer','UI Designer'],
                'techs'    => ['Flutter','Dart','Firebase'],
                'tools'    => ['Android Studio','Flutter SDK','Firebase Console','Dart DevTools','Android Emulator','GitHub','Figma','Canva'],
                'github'   => 'https://github.com/Clarestabertha/soedmarket',
            ],
            [
                'title'    => 'Mulan',
                'tagline'  => 'Mobile Programming Course Project - Simple Mobile Application',
                'desc'     => 'Aplikasi Android sederhana yang dikembangkan sebagai proyek praktikum Pemrograman Mobile menggunakan Flutter. Aplikasi mengimplementasikan fitur dasar seperti halaman utama, form input, dan navigasi antar halaman sebagai sarana memahami konsep fundamental pengembangan aplikasi mobile.',
                'images'   => [
                    'images/project/m1.png',
                    'images/project/m2.png',
                    'images/project/m3.png',
                    'images/project/m4.png',
                    'images/project/m5.png',
                ],
                'icon'     => 'fa-mobile-screen',
                'accent'   => '#ef4444',
                'accentBg' => 'rgba(239,68,68,0.15)',
                'accentBd' => 'rgba(239,68,68,0.3)',
                'label'    => 'Academic Project',
                'roles'    => ['Flutter Developer','UI Designer','Software Tester'],
                'techs'    => ['Flutter','Dart'],
                'tools'    => ['Android Studio','Android Emulator'],
            ],
            [
                'title'    => 'SIMASBA',
                'tagline'  => 'Building & Asset Management Information System',
                'desc'     => 'Sistem Informasi Manajemen Bangunan dan Gedung (SIMASBA) berbasis web yang dikembangkan selama kerja praktik di PT KAI DAOP V Purwokerto untuk membantu manajer dan asisten manajer dalam mengelola, memantau, dan mendokumentasikan data aset bangunan secara digital, terstruktur, dan efisien.',
                'images'   => [
                    'images/project/smb1.png',
                    'images/project/smb2.png',
                    'images/project/smb3.png',
                    'images/project/smb4.png',
                    'images/project/smb5.png',
                    'images/project/smb6.png',
                    'images/project/smb7.png',
                    'images/project/smb8.png',
                    'images/project/smb9.png',
                ],
                'icon'     => 'fa-building',
                'accent'   => '#38BDF8',
                'accentBg' => 'rgba(56,189,248,0.18)',
                'accentBd' => 'rgba(56,189,248,0.45)',
                'label'    => 'Internship Project',
                'roles'    => ['System Analyst','Full Stack Developer','UI Designer','Software Tester'],
                'techs'    => ['Laravel','PHP','Tailwind CSS','MySQL','HTML','JavaScript'],
                'tools'    => ['Visual Studio Code','Laragon','Figma','GitHub','Google Drive'],
                'github'   => 'https://github.com/Clarestabertha/SIMASBA',
            ],
            [
                'title'    => 'IoT Automatic Barrier Gate System',
                'tagline'  => 'Embedded Systems Programming Course Project - IoT Based Automatic Barrier Gate Prototype',
                'desc'     => 'Sistem palang pintu otomatis berbasis IoT yang dikembangkan sebagai proyek mata kuliah Pemrograman Sistem Tertanam. Sistem memanfaatkan NodeMCU (ESP8266), sensor ultrasonik, dan motor servo untuk mendeteksi kendaraan serta mengontrol buka-tutup palang secara otomatis guna meningkatkan efisiensi dan keamanan akses masuk-keluar.',
                'images'   => [
                    'images/project/pp1.png',
                    'images/project/pp2.png',
                    'images/project/pp3.png',
                    'images/project/pp4.jpg',
                    'images/project/pp5.jpg',
                ],
                'icon'     => 'fa-microchip',
                'accent'   => '#10b981',
                'accentBg' => 'rgba(16,185,129,0.15)',
                'accentBd' => 'rgba(16,185,129,0.30)',
                'label'    => 'IoT Project',
                'roles'    => ['Embedded Systems Developer','IoT Developer','Hardware Designer'],
                'techs'    => ['PlatformIO','IoT','Arduino Framework'],
                'tools'    => ['Visual Studio Code','Breadboard','NodeMCU (ESP8266)','Ultrasonic Sensor','Infrared Obstacle Sensor','Servo Motor','Buzzer','Jumper Wires','Web Server','Micro USB Cable'],
                'github'   => 'https://github.com/nabillatsani/ProjekPST',
                'youtube'  => 'https://www.youtube.com/watch?v=xbvDmkhNzoI&feature=youtu.be',
            ],
            [
                'title'    => 'Bone Disease Expert System',
                'tagline'  => 'Expert systems course project - Backward Chaining Method for Bone Disease Diagnosis',
                'desc'     => 'Sistem pakar berbasis web yang dirancang untuk mendiagnosis penyakit tulang berdasarkan gejala yang dialami pengguna menggunakan metode inferensi Backward Chaining. Sistem mengimplementasikan basis pengetahuan dan aturan inferensi untuk menghasilkan diagnosis secara interaktif dan sistematis.',
                'images'   => [
                    'images/project/sp1.png',
                    'images/project/sp2.png',
                    'images/project/sp3.png',
                    'images/project/sp4.png',
                    'images/project/sp5.png',
                    'images/project/sp6.png',
                    'images/project/sp7.png',
                    'images/project/sp8.png',
                    'images/project/sp9.png',
                ],
                'icon'     => 'fa-stethoscope',
                'accent'   => '#fb923c',
                'accentBg' => 'rgba(251,146,60,0.15)',
                'accentBd' => 'rgba(251,146,60,0.35)',
                'label'    => 'Expert System',
                'roles'    => ['System Analyst','Frontend Developer','Software Tester'],
                'techs'    => ['CodeIgniter 3','PHP','MySQL','JavaScript','HTML','CSS','Tailwind CSS','Bootstrap'],
                'tools'    => ['Visual Studio Code','Laragon','Canva','Google Drive'],
                'github'   => 'https://github.com/yourrepo/expert-system',
            ],
            [
                'title'    => 'My Portfolio',
                'tagline'  => 'Personal Portfolio Website showcasing projects',
                'desc'     => 'Website portofolio pribadi yang dirancang untuk menampilkan profil, pengalaman, pendidikan, keahlian, sertifikasi, dan proyek secara profesional. 
                Website ini dibangun menggunakan Laravel 12 dan Tailwind CSS dengan desain yang responsif, modern, dan mudah dinavigasi untuk memberikan pengalaman pengguna yang optimal.',
                'images'   => [
                    'images/project/portfolio1.png',
                    'images/project/portfolio2.png',
                    'images/project/portfolio3.png',
                    'images/project/portfolio4.png',
                    'images/project/portfolio5.png',
                    'images/project/portfolio6.png',
                ],
                'icon'     => 'fa-briefcase',
                'accent'   => '#c084fc',
                'accentBg' => 'rgba(192,132,252,0.15)',
                'accentBd' => 'rgba(192,132,252,0.3)',
                'label'    => 'Portfolio',
                'roles'    => ['Full Stack Developer','UI/UX Designer'],
                'techs'    => ['Laravel','Tailwind CSS','JavaScript','HTML','CSS'],
                'tools'    => ['Antigravity','Figma','GitHub'],
                'github'   => '',
            ],
        ];
        @endphp

        {{-- Project List --}}
        <div style="display:flex; flex-direction:column; gap:40px;">

            @foreach($projects as $i => $p)
            @php $pid = 'proj-' . $i; $totalImgs = count($p['images']); @endphp
            <div
                id="{{ $pid }}-card"
                class="project-card-reveal"
                data-side="{{ $i % 2 === 0 ? 'left' : 'right' }}"
                style="
                    position:relative;
                    border-radius:24px;
                    border:1px solid rgba(255,255,255,0.1);
                    background: linear-gradient(145deg, rgba(30,41,59,0.7), rgba(15,23,42,0.5));
                    backdrop-filter: blur(12px);
                    -webkit-backdrop-filter: blur(12px);
                    overflow:hidden;
                    transition: border-color 0.3s ease, transform .35s cubic-bezier(.16,1,.3,1), box-shadow .35s ease, opacity .8s ease;
                "
                onmouseenter="pauseSlideshow('{{ $pid }}')"
                onmouseleave="resumeSlideshow('{{ $pid }}')"
            >
                {{-- Glow blob --}}
                <div class="project-blob" style="position:absolute; top:-40px; {{ $i % 2 === 0 ? 'right:-40px' : 'left:-40px' }}; width:180px; height:180px; border-radius:50%; background:{{ $p['accent'] }}; opacity:.12; filter:blur(50px); pointer-events:none;"></div>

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
                            <div class="project-icon-pop" style="width:36px; height:36px; border-radius:10px; flex-shrink:0; display:flex; align-items:center; justify-content:center; background:{{ $p['accentBg'] }}; border:1px solid {{ $p['accentBd'] }}; margin-top:2px;">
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
                                        class="tag-pop"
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
                                        <i class="fa-brands fa-github"
                                        style="font-size:13px; color:#cbd5e1; transition:.25s;"></i>

                                        <span
                                            style="font-size:10px; font-weight:600; color:#cbd5e1; transition:.25s;">
                                            GitHub
                                        </span>
                                    </a>
                                    @endif
                                    @if(!empty($p['youtube']))
                                    <a href="{{ $p['youtube'] }}" target="_blank" rel="noopener noreferrer"
                                        class="tag-pop"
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
                        <div class="project-divider" style="height:1px; background:rgba(255,255,255,0.07); margin:4px 0 14px;"></div>

                        {{-- Deskripsi --}}
                        <p style="font-size:12px; color:#94a3b8; line-height:1.7; margin:0 0 16px;">{{ $p['desc'] }}</p>

                        {{-- Peran --}}
                        <div style="margin-bottom:14px;">
                            <div style="display:flex; align-items:center; gap:8px; margin-bottom:7px;">
                                <i class="fa-solid fa-user-tie" style="font-size:11px; color:{{ $p['accent'] }};"></i>
                                <span style="font-size:11px; color:#cbd5e1; font-weight:600;">Peran</span>
                            </div>
                            <div style="display:flex; flex-wrap:wrap; gap:6px;">
                                @foreach($p['roles'] as $rIdx => $role)
                                <span class="tag-pop" style="transition-delay:{{ $rIdx * 40 }}ms; padding:3px 10px; border-radius:20px; font-size:10px; font-weight:600; background:{{ $p['accentBg'] }}; color:{{ $p['accent'] }}; border:1px solid {{ $p['accentBd'] }};">{{ $role }}</span>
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
                                @foreach($p['techs'] as $tIdx => $tech)
                                <span class="tag-pop" style="transition-delay:{{ 100 + $tIdx * 40 }}ms; padding:3px 9px; border-radius:5px; font-size:10px; font-weight:600; letter-spacing:0.04em; background:{{ $p['accentBg'] }}; color:{{ $p['accent'] }}; border:1px solid {{ $p['accentBd'] }};">{{ $tech }}</span>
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
                                @foreach($p['tools'] as $toIdx => $tool)
                                <span class="tag-pop" style="transition-delay:{{ 200 + $toIdx * 30 }}ms; padding:3px 9px; border-radius:5px; font-size:10px; font-weight:500; background:rgba(255,255,255,0.05); color:#94a3b8; border:1px solid rgba(255,255,255,0.1);">{{ $tool }}</span>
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

/* ===== Reveal umum (heading) ===== */

.reveal-fade{
    opacity:0;
    transform:translateY(25px);
    transition: opacity .7s ease, transform .7s cubic-bezier(.16,1,.3,1);
}

.reveal-fade.is-visible{
    opacity:1;
    transform:translateY(0);
}

/* ===== Card project: slide-in bergantian kiri/kanan ===== */

.project-card-reveal{
    opacity:0;
}

.project-card-reveal[data-side="left"]{
    transform:translateX(-50px);
}

.project-card-reveal[data-side="right"]{
    transform:translateX(50px);
}

.project-card-reveal.is-visible{
    opacity:1;
    transform:translateX(0) !important;
}

.project-card-reveal:hover{
    border-color:rgba(255,255,255,0.22) !important;
    transform:translateY(-4px) !important;
    box-shadow:0 16px 40px rgba(0,0,0,.3);
}

/* ===== Blob melayang halus, terus-menerus ===== */

.project-blob{
    animation: project-blob-float 7s ease-in-out infinite;
}

@keyframes project-blob-float{
    0%, 100%{ transform:translate(0,0) scale(1); }
    50%{ transform:translate(10px,-12px) scale(1.08); }
}

/* ===== Icon project: pop-in + hover wiggle ===== */

.project-icon-pop{
    transform:scale(.4) rotate(-15deg);
    opacity:0;
    transition: transform .55s cubic-bezier(.34,1.56,.64,1), opacity .4s ease;
    transition-delay:.15s;
}

.project-card-reveal.is-visible .project-icon-pop{
    transform:scale(1) rotate(0deg);
    opacity:1;
}

.project-card-reveal:hover .project-icon-pop{
    transform:scale(1.1) rotate(0deg) !important;
    transition: transform .25s ease;
}

/* ===== Divider tumbuh dari kiri ===== */

.project-divider{
    transform:scaleX(0);
    transform-origin:left;
    transition: transform .7s cubic-bezier(.65,0,.35,1);
    transition-delay:.2s;
}

.project-card-reveal.is-visible .project-divider{
    transform:scaleX(1);
}

/* ===== Tag/badge stagger pop (Peran, Teknologi, Tools, GitHub, YouTube) ===== */

.tag-pop{
    opacity:0;
    transform:translateY(8px) scale(.92);
    transition-property: opacity, transform, background, border-color, box-shadow;
    transition-duration:.45s, .45s, .25s, .25s, .25s;
    transition-timing-function: cubic-bezier(.34,1.56,.64,1);
}

.project-card-reveal.is-visible .tag-pop{
    opacity:1;
    transform:translateY(0) scale(1);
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

// Intersection Observer: mulai slideshow + trigger reveal animasi hanya saat card terlihat di viewport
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
                entry.target.classList.add('is-visible');
            } else {
                clearInterval(slideshowTimers[pid]);
                clearInterval(progressTimers[pid]);
                var paused = document.getElementById(pid + '-paused');
                if (paused) paused.value = '0';
                var bar = document.getElementById(pid + '-progress');
                if (bar) bar.style.width = '0%';
                entry.target.classList.remove('is-visible');
            }
        });
    }, { threshold: 0.3 });

    pids.forEach(function(pid) {
        var card = document.getElementById(pid + '-card');
        if (card) observer.observe(card);
    });

    // ---- Observer tambahan khusus heading (di luar loop card) ----
    var headingEl = document.querySelector('.reveal-fade[data-reveal]');
    if (headingEl) {
        var headObserver = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                } else {
                    entry.target.classList.remove('is-visible');
                }
            });
        }, { threshold: 0.2 });
        headObserver.observe(headingEl);
    }
});
</script>

@include('sections.footer')

@endsection