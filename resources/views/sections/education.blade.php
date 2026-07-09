<section id="pendidikan" class="py-20 px-4 sm:px-12 md:px-20">
    <div class="max-w-6xl mx-auto">

        <!-- Judul -->
        <div class="text-center mb-14 reveal-item" data-reveal>
            <span class="text-indigo-300 tracking-[0.3em] uppercase text-xs font-bold"> Education </span>
            <h2 class="text-3xl font-bold text-white mb-3">
                Riwayat Pendidikan
            </h2>
        </div>

        <!-- Timeline -->
        <div class="relative" id="timeline-container">

            <!-- Garis Timeline (animated draw) -->
            <div class="absolute top-8 left-0 right-0 h-1 bg-white/10 overflow-hidden rounded-full hidden md:block">
                <div id="timeline-line" class="h-full bg-gradient-to-r from-indigo-400 to-indigo-300 rounded-full" style="width:0%;"></div>
            </div>

            <div class="grid md:grid-cols-2 gap-12 relative">

                <!-- SMA -->
                <div class="flex flex-col items-center text-center reveal-item" data-reveal data-delay="0">

                    <!-- Logo -->
                    <div class="w-16 h-16 bg-white rounded-2xl p-2.5 shadow-lg z-10 logo-pop">
                        <img
                            src="{{ asset('images/sma.png') }}"
                            alt="SMA Negeri 1 Purwokerto"
                            class="w-full h-full object-contain"
                        >
                    </div>

                    <div class="w-full max-w-md">
                        <span class="inline-block mt-4 px-3 py-1 rounded-full bg-indigo-500/20 text-white text-xs badge-pulse">
                            2019 - 2022
                        </span>

                        <h3 class="text-xl font-semibold text-white mt-2">
                            SMA Negeri 1 Purwokerto
                        </h3>

                        <p class="text-gray-300">
                            MIPA
                        </p>
                    </div>

                </div>

                <!-- Universitas -->
                <div class="flex flex-col items-center text-center reveal-item" data-reveal data-delay="200">

                    <!-- Logo -->
                    <div class="w-16 h-16 bg-white rounded-2xl p-2.5 shadow-lg z-10 logo-pop">
                        <img
                            src="{{ asset('images/unsoed.png') }}"
                            alt="Universitas Jenderal Soedirman"
                            class="w-full h-full object-contain"
                        >
                    </div>

                    <div class="w-full max-w-md">
                        <span class="inline-block mt-4 px-3 py-1 rounded-full bg-indigo-500/20 text-white text-xs badge-pulse">
                            2022 - 2026
                        </span>

                        <h3 class="text-xl font-semibold text-white mt-2">
                            Universitas Jenderal Soedirman
                        </h3>

                        <p class="text-gray-300">
                            S1 Informatika
                        </p>

                        <div class="inline-flex items-center gap-1.5 mt-2 px-3 py-1 rounded-full text-xs font-semibold bg-cyan-500/10 text-cyan-300 border border-cyan-500/25 shadow-sm">
                            <i class="fa-solid fa-graduation-cap text-cyan-400"></i>
                            <span>Cum Laude (3.5 Tahun)</span>
                        </div>

                        <!-- Card Beasiswa Bank Indonesia -->
                        <div class="mt-4 rounded-[12px] overflow-hidden w-full glow-card"
                             style="background:rgba(251,191,36,0.08); border:1px solid rgba(251,191,36,0.35);">

                            <!-- Header -->
                            <div class="flex items-center gap-2 px-4 py-3"
                                 style="border-bottom:1px solid rgba(251,191,36,0.2);">
                                <div class="w-6 h-6 rounded-full flex items-center justify-center flex-shrink-0"
                                     style="background:rgba(251,191,36,0.2);">
                                    <i class="fa-solid fa-award" style="font-size:11px; color:#fbbf24;"></i>
                                </div>
                                <p class="text-sm font-semibold flex-1 text-left" style="color:#fde68a;">
                                    Beasiswa Bank Indonesia
                                </p>
                                <span class="rounded-full px-2 py-[2px] text-[10px] font-semibold flex-shrink-0"
                                      style="background:rgba(251,191,36,0.2); border:1px solid rgba(251,191,36,0.3); color:white;">
                                    2 Periode
                                </span>
                            </div>

                            <!-- Dua periode -->
                            <div class="grid grid-cols-2">
                                <div class="flex flex-col items-center gap-1 py-3 px-2 period-box"
                                     style="border-right:1px solid rgba(251,191,36,0.2);">
                                    <i class="fa-regular fa-calendar" style="font-size:11px; color:#b45309;"></i>
                                    <span class="text-xs font-semibold" style="color:#fde68a;">2024</span>
                                    <span style="font-size:10px; color:white;">Periode I</span>
                                </div>
                                <div class="flex flex-col items-center gap-1 py-3 px-2 period-box">
                                    <i class="fa-regular fa-calendar" style="font-size:11px; color:#b45309;"></i>
                                    <span class="text-xs font-semibold" style="color:#fde68a;">2025</span>
                                    <span style="font-size:10px; color:white;">Periode II</span>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
</section>

<style>

/* ===== REVEAL ON SCROLL ===== */

.reveal-item{
    opacity:0;
    transform:translateY(40px);
    transition: opacity .8s ease, transform .8s cubic-bezier(.16,1,.3,1);
}

.reveal-item.is-visible{
    opacity:1;
    transform:translateY(0);
}

/* ===== LOGO POP ===== */

.logo-pop{
    transform:scale(.4) rotate(-15deg);
    opacity:0;
    transition: transform .7s cubic-bezier(.34,1.56,.64,1), opacity .5s ease;
}

.reveal-item.is-visible .logo-pop{
    transform:scale(1) rotate(0deg);
    opacity:1;
}

.logo-pop{
    transition-delay:.25s;
}

/* ===== BADGE PULSE ===== */

.badge-pulse{
    animation: badge-glow 2.5s ease-in-out infinite;
}

@keyframes badge-glow{
    0%, 100%{
        box-shadow: 0 0 0 0 rgba(99,102,241,.4);
    }
    50%{
        box-shadow: 0 0 0 6px rgba(99,102,241,0);
    }
}

/* ===== TIMELINE LINE ===== */

#timeline-line{
    transition: width 1.4s cubic-bezier(.65,0,.35,1);
}

/* ===== GLOW CARD (beasiswa) ===== */

.glow-card{
    position:relative;
    transition: transform .4s ease, box-shadow .4s ease;
}

.glow-card:hover{
    transform:translateY(-4px);
    box-shadow: 0 10px 30px rgba(251,191,36,.15);
}

.period-box{
    transition: background .3s ease;
}

.period-box:hover{
    background:rgba(251,191,36,.08);
}

</style>

<script>
(function () {

    // ===== 1. Reveal on scroll (fade-up bertahap) =====
    const revealItems = document.querySelectorAll('#pendidikan .reveal-item');

    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {

                const delay = entry.target.dataset.delay || 0;

                setTimeout(() => {
                    entry.target.classList.add('is-visible');
                }, delay);

                revealObserver.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.2
    });

    revealItems.forEach((item) => revealObserver.observe(item));

    // ===== 2. Timeline line menggambar dari kiri ke kanan =====
    const timelineContainer = document.getElementById('timeline-container');
    const timelineLine = document.getElementById('timeline-line');

    if (timelineContainer && timelineLine) {

        const lineObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {

                    setTimeout(() => {
                        timelineLine.style.width = '100%';
                    }, 150);

                    lineObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.3
        });

        lineObserver.observe(timelineContainer);
    }

})();
</script>