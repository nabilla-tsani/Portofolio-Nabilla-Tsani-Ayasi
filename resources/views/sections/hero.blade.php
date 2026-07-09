<section id="beranda" class="min-h-screen pt-16 pb-12 md:pt-20 md:pb-0 flex items-center justify-center px-4 sm:px-12 md:px-20 w-full overflow-x-hidden">

    <div class="max-w-7xl w-full mx-auto">

        <div class="grid grid-cols-1 lg:grid-cols-[6.5fr_3.5fr] gap-8 md:gap-10 lg:gap-12 items-center w-full">

            <div class="flex justify-center order-1 lg:order-2 mb-0 w-full">

                <div class="relative">

                    <div class="absolute inset-0 bg-indigo-500 rounded-full blur-3xl opacity-25"></div>

                    <div class="flip-card">

                        <div class="flip-card-inner">

                            <div class="flip-card-front">
                                <img src="{{ asset('images/profil.jpeg') }}" alt="Foto Depan">
                            </div>

                            <div class="flip-card-back">
                                <img src="{{ asset('images/wisuda.jpeg') }}" alt="Foto Belakang">
                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <div class="text-center lg:text-left order-2 lg:order-1 w-full px-2 sm:px-0 flex flex-col items-center lg:items-start">

                <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-2 md:mb-4 lg:mb-6 leading-tight">
                    Hi, I'm
                    <span class="text-indigo-300 block sm:inline">
                        Nabilla Tsani Ayasi
                    </span>
                </h1>

                <h2 class="text-base sm:text-2xl md:text-3xl lg:text-2xl font-medium text-gray-200 mb-5 md:mb-8">
                    Web Development | System Analyst | Management System
                </h2>

                <p class="text-sm sm:text-lg md:text-lg lg:text-sm text-gray-300 leading-relaxed mb-3 max-w-xl mx-auto lg:mx-0">
                    Fresh Graduate Informatika dengan pengalaman dalam analisis sistem, 
                    pengembangan aplikasi berbasis web, dan pengelolaan Sistem Manajemen Terpadu. 
                    Memiliki kemampuan menerjemahkan kebutuhan bisnis menjadi solusi digital yang efektif dan terstruktur.
                </p>

                <p class="flex items-center justify-center lg:justify-start gap-2 text-sm sm:text-lg md:text-lg text-gray-300 mb-3 md:mb-4">
                    <i class="fa-solid fa-location-dot text-red-400"></i>
                    <span>Purwokerto, Jawa Tengah</span>
                </p>

                <div class="flex justify-center lg:justify-start gap-4 mb-4 md:mb-5">

                    <a href="https://www.linkedin.com/in/nabilla-tsani-ayasi/"
                         target="_blank"
                         class="w-10 h-10 sm:w-12 sm:h-12 flex items-center justify-center rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white hover:bg-blue-600 transition duration-300">
                        <i class="fa-brands fa-linkedin-in text-sm sm:text-base"></i>
                    </a>

                    <a href="https://instagram.com/na.billaaaaaa"
                         target="_blank"
                         class="w-10 h-10 sm:w-12 sm:h-12 flex items-center justify-center rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white hover:bg-pink-600 transition duration-300">
                        <i class="fa-brands fa-instagram text-sm sm:text-base"></i>
                    </a>

                    <a href="mailto:nabilla.tsani@gmail.com"
                         target="_blank"
                         class="w-10 h-10 sm:w-12 sm:h-12 flex items-center justify-center rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white hover:bg-red-600 transition duration-300">
                        <i class="fa-solid fa-envelope text-sm sm:text-base"></i>
                    </a>

                </div>

                <div class="flex flex-col sm:flex-row justify-center lg:justify-start gap-4">
                    <a href="https://drive.google.com/file/d/1rXfHzzSXEeiBF6q1lHbW5bR6e7rRIfWZ/view?usp=sharing"
                        target="_blank"
                        class="btn-cv group">
                        <span class="btn-cv-glow"></span>
                        <span class="btn-cv-content">
                            <span class="btn-cv-shine"></span>
                            <span class="z-10">Lihat CV</span>
                            <i class="fa-solid fa-arrow-up-right-from-square btn-cv-icon-arrow z-10"></i>
                        </span>
                    </a>
                </div>

            </div>

        </div>

        @php
            $techSkills = [
                ['name' => 'Laravel',     'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/laravel/laravel-original.svg'],
                ['name' => 'CodeIgniter', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/codeigniter/codeigniter-plain.svg'],
                ['name' => 'Flutter',     'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/flutter/flutter-original.svg'],
                ['name' => 'PHP',         'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg'],
                ['name' => 'MySQL',       'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original.svg'],
                ['name' => 'PostgreSQL',  'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/postgresql/postgresql-original.svg'],
                ['name' => 'JavaScript',  'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg'],
                ['name' => 'HTML',        'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg'],
                ['name' => 'CSS',         'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg'],
                ['name' => 'Tailwind',    'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/tailwindcss/tailwindcss-original.svg'],
                ['name' => 'Livewire',    'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/livewire/livewire-original.svg'],
            ];
        @endphp

        <div class="mt-6 md:mt-8 w-full">
            <div class="marquee-wrapper">
                <div class="marquee-track">
                    @for ($i = 0; $i < 2; $i++)
                        @foreach ($techSkills as $skill)
                            <div class="skill-tag">
                                <img src="{{ $skill['icon'] }}" alt="{{ $skill['name'] }}">
                                <span>{{ $skill['name'] }}</span>
                            </div>
                        @endforeach
                    @endfor
                </div>
            </div>
        </div>

    </div>

</section>

<style>
/* --- RESPONSIVITAS UKURAN FLIP CARD --- */
.flip-card {
    width: 200px;
    height: 200px;
    perspective: 1500px;
    cursor: pointer;
}

@media (min-width: 640px) {
    .flip-card {
        width: 240px;
        height: 240px;
    }
}

@media (min-width: 768px) {
    .flip-card {
        width: 260px;
        height: 260px;
    }
}

@media (min-width: 1024px) {
    .flip-card {
        width: 320px;
        height: 320px;
    }
}

/* --- ANIMASI & BENTUK FLIP CARD --- */
.flip-card-inner {
    position: relative;
    width: 100%;
    height: 100%;
    transform-style: preserve-3d;
    transition: transform 1s cubic-bezier(.23,1,.32,1);
}

.flip-card:hover .flip-card-inner {
    transform: rotateY(180deg);
}

.flip-card-front,
.flip-card-back {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
    border-radius: 9999px;
    border: 5px solid rgba(255,255,255,.95);
    backface-visibility: hidden;
    -webkit-backface-visibility: hidden;
    box-shadow:
        0 15px 35px rgba(0,0,0,.25),
        0 0 25px rgba(99,102,241,.15);
}

@media (min-width: 768px) {
    .flip-card-front,
    .flip-card-back {
        border-width: 8px;
    }
}

.flip-card-back {
    transform: rotateY(180deg);
    border-color: #a5b4fc;
}

.flip-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .6s ease;
}

.flip-card:hover img {
    transform: scale(1.08);
}

/* --- RESPONSIVITAS MARQUEE --- */
.marquee-wrapper {
    overflow: hidden;
    position: relative;
    width: 100%;
    -webkit-mask-image: linear-gradient(to right, transparent 0%, black 8%, black 92%, transparent 100%);
    mask-image: linear-gradient(to right, transparent 0%, black 8%, black 92%, transparent 100%);
}

.marquee-track {
    display: flex;
    width: max-content;
    gap: 0.6rem;
    animation: marquee-scroll 25s linear infinite;
}

@media (min-width: 768px) {
    .marquee-track {
        gap: 1rem;
    }
}

.skill-tag {
    flex: 0 0 auto;
    display: flex;
    align-items: center;
    gap: .3rem;
    padding: .3rem .7rem;
    border-radius: 9999px;
    background: rgba(255,255,255,.08);
    backdrop-filter: blur(6px);
    border: 1px solid rgba(255,255,255,.15);
    color: #e5e7eb;
    font-size: .7rem;
    white-space: nowrap;
}

@media (min-width: 768px) {
    .skill-tag {
        font-size: .85rem;
        padding: .4rem 1rem;
        gap: .4rem;
    }
}

.skill-tag img {
    width: 14px;
    height: 14px;
    object-fit: contain;
}

@media (min-width: 768px) {
    .skill-tag img {
        width: 20px;
        height: 20px;
    }
}

@keyframes marquee-scroll {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}

/* --- BUTTON CV PREMIUM STYLE --- */
.btn-cv {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 1.5px; /* Border thickness */
    border-radius: 9999px; /* Max border radius */
    background: linear-gradient(135deg, #a5b4fc, #818cf8, #a5b4fc); /* Indigo-300, Indigo-400, Indigo-300 */
    background-size: 200% 200%;
    animation: gradient-shift 4s ease infinite;
    text-decoration: none;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 4px 20px rgba(165, 180, 252, 0.2);
    overflow: visible;
}

.btn-cv:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(165, 180, 252, 0.35), 0 0 15px rgba(129, 140, 248, 0.25);
}

.btn-cv:active {
    transform: translateY(-0.5px);
}

/* Glow underlay */
.btn-cv-glow {
    position: absolute;
    inset: -1px;
    background: linear-gradient(135deg, #a5b4fc, #818cf8, #a5b4fc);
    background-size: 200% 200%;
    animation: gradient-shift 4s ease infinite;
    border-radius: 9999px; /* Max border radius */
    z-index: 1;
    opacity: 0.35;
    filter: blur(8px);
    transition: opacity 0.3s ease, filter 0.3s ease;
}

.btn-cv:hover .btn-cv-glow {
    opacity: 0.7;
    filter: blur(12px);
}

/* Button Content Container */
.btn-cv-content {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 28px;
    background: #0f172a; /* Slate 900 background */
    color: #a5b4fc; /* Same color as the name (indigo-300) */
    border-radius: 9999px; /* Max border radius */
    font-size: 0.875rem;
    font-weight: 600;
    width: 100%;
    height: 100%;
    z-index: 2;
    overflow: hidden;
    transition: all 0.3s ease;
}

@media (min-width: 640px) {
    .btn-cv-content {
        padding: 12px 36px;
        font-size: 1rem;
        gap: 10px;
    }
}

.btn-cv:hover .btn-cv-content {
    background: #1e1b4b; /* Deep Indigo Slate */
    color: #ffffff; /* Turns white on hover for high contrast */
}

/* Shine reflection effect */
.btn-cv-shine {
    position: absolute;
    top: 0;
    left: -100%;
    width: 50%;
    height: 100%;
    background: linear-gradient(
        to right,
        rgba(255, 255, 255, 0) 0%,
        rgba(255, 255, 255, 0.15) 30%,
        rgba(255, 255, 255, 0.25) 50%,
        rgba(255, 255, 255, 0.15) 70%,
        rgba(255, 255, 255, 0) 100%
    );
    transform: skewX(-25deg);
    z-index: 5;
}

.btn-cv:hover .btn-cv-shine {
    animation: btn-shine-anim 1.2s ease-out;
}

/* Arrow Icon Styling */
.btn-cv-icon-arrow {
    font-size: 0.8em;
    opacity: 0.7;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    z-index: 10;
}

.btn-cv:hover .btn-cv-icon-arrow {
    opacity: 1;
    transform: translate(3px, -3px);
    color: #ffffff;
}

@keyframes gradient-shift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

@keyframes btn-shine-anim {
    0% { left: -100%; }
    100% { left: 150%; }
}
</style>