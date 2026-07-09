<section id="keahlian" class="py-20 px-8 lg:px-20">
    <div class="max-w-6xl mx-auto">

        <!-- Heading -->
        <div class="text-center mb-12 reveal-card" data-reveal>
            <span class="text-indigo-300 tracking-[0.2em] uppercase text-xs font-bold">
                Expertise
            </span>
            <h2 class="text-3xl font-bold text-white mt-2">
                Skills & Tools
            </h2>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">

            <!-- Technical Skills -->
            <div class="relative overflow-hidden bg-white/[0.07] backdrop-blur-md border border-white/[0.13] rounded-[22px] p-5 hover:-translate-y-1 hover:border-white/25 transition-all duration-300 reveal-card md:col-span-2 lg:col-span-1" data-reveal data-delay="0">

                <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-indigo-400 to-violet-400"></div>

                <div class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 rounded-xl bg-indigo-400/10 flex items-center justify-center icon-float">
                        <i class="fa-solid fa-code text-indigo-300"></i>
                    </div>

                    <h3 class="text-white font-semibold text-sm">
                        Technical Skills
                    </h3>
                </div>

                <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-1">

                    @php
                    $groupedTechSkills = [
                        'Programming & Backend' => [
                            ['name' => 'PHP',        'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg'],
                            ['name' => 'Laravel',    'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/laravel/laravel-original.svg'],
                            ['name' => 'CodeIgniter','icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/codeigniter/codeigniter-plain.svg'],
                            ['name' => 'Livewire',   'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/livewire/livewire-original.svg'],
                            ['name' => 'MySQL',      'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original.svg'],
                            ['name' => 'PostgreSQL', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/postgresql/postgresql-original.svg'],
                            ['name' => 'REST API',   'icon' => 'fa-solid fa-network-wired'],
                            ['name' => 'AI Integration', 'icon' => 'fa-solid fa-brain'],
                        ],
                        'Frontend & Mobile' => [
                            ['name' => 'HTML',       'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg'],
                            ['name' => 'CSS',        'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg'],
                            ['name' => 'Bootstrap',  'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/bootstrap/bootstrap-original.svg'],
                            ['name' => 'Tailwind',   'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/tailwindcss/tailwindcss-original.svg'],
                            ['name' => 'JavaScript', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg'],
                            ['name' => 'Flutter',    'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/flutter/flutter-original.svg'],
                        ],
                        'Systems & Analysis' => [
                            ['name' => 'System Analysis',      'icon' => 'fa-solid fa-diagram-project'],
                            ['name' => 'Business Analysis',    'icon' => 'fa-solid fa-chart-line'],
                            ['name' => 'Requirement Gathering','icon' => 'fa-solid fa-clipboard-list'],
                            ['name' => 'UML',                  'icon' => 'fa-solid fa-sitemap'],
                        ],
                    ];
                    $globalIndex = 0;
                    @endphp

                    @foreach($groupedTechSkills as $category => $skills)
                    <div class="space-y-2">
                        <h4 class="text-indigo-300/80 text-[11px] uppercase tracking-wider font-semibold">
                            {{ $category }}
                        </h4>
                        <div class="flex flex-wrap gap-2">
                            @foreach($skills as $skill)
                            <span class="tag-pop flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium text-slate-200 bg-white/[0.06] border border-white/[0.12] hover:bg-indigo-400/[0.12] hover:border-indigo-400/[0.35] hover:-translate-y-1 transition-all duration-300" style="transition-delay:{{ $globalIndex * 40 }}ms">
                                @if(str_starts_with($skill['icon'], 'http'))
                                    <img src="{{ $skill['icon'] }}" alt="" class="w-4 h-4 object-contain">
                                @else
                                    <i class="{{ $skill['icon'] }} text-indigo-300/90 text-xs w-4 h-4 flex items-center justify-center"></i>
                                @endif
                                {{ $skill['name'] }}
                            </span>
                            @php $globalIndex++; @endphp
                            @endforeach
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>

            <!-- Soft Skills -->
            <div class="relative overflow-hidden bg-white/[0.07] backdrop-blur-md border border-white/[0.13] rounded-[22px] p-5 hover:-translate-y-1 hover:border-white/25 transition-all duration-300 reveal-card" data-reveal data-delay="150">

                <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-purple-400 to-fuchsia-400"></div>

                <div class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 rounded-xl bg-purple-400/10 flex items-center justify-center icon-float">
                        <i class="fa-solid fa-user-group text-purple-300"></i>
                    </div>

                    <h3 class="text-white font-semibold text-sm">
                        Soft Skills
                    </h3>
                </div>

                @php
                $softSkills = [
                    ['label' => 'Communication', 'pct' => 90],
                    ['label' => 'Leadership', 'pct' => 85],
                    ['label' => 'Teamwork', 'pct' => 95],
                    ['label' => 'Problem Solving', 'pct' => 90],
                    ['label' => 'Analytical Thinking', 'pct' => 88],
                    ['label' => 'Critical Thinking', 'pct' => 85],
                    ['label' => 'Time Management', 'pct' => 82],
                    ['label' => 'Attention to Detail', 'pct' => 85],
                    ['label' => 'Project Coordination', 'pct' => 87],
                ];
                @endphp

                @foreach($softSkills as $item)
                <div class="flex items-center gap-3 py-2.5 border-b border-white/[0.06] last:border-b-0">

                    <div class="w-2 h-2 rounded-full bg-violet-400 flex-shrink-0 dot-pulse"></div>

                    <span class="flex-1 text-slate-300 text-[13px]">
                        {{ $item['label'] }}
                    </span>

                    <div class="w-[70px] h-1.5 rounded-full bg-white/10 overflow-hidden">
                        <div
                            class="skill-bar h-full rounded-full bg-gradient-to-r from-indigo-400 to-purple-400"
                            data-pct="{{ $item['pct'] }}"
                            style="width: 0%">
                        </div>
                    </div>

                </div>
                @endforeach

            </div>

            <!-- Tools -->
            <div class="relative overflow-hidden bg-white/[0.07] backdrop-blur-md border border-white/[0.13] rounded-[22px] p-5 hover:-translate-y-1 hover:border-white/25 transition-all duration-300 reveal-card" data-reveal data-delay="300">

                <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-pink-400 to-rose-400"></div>

                <div class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 rounded-xl bg-pink-400/10 flex items-center justify-center icon-float">
                        <i class="fa-solid fa-screwdriver-wrench text-pink-300"></i>
                    </div>

                    <h3 class="text-white font-semibold text-sm">
                        Tools
                    </h3>
                </div>

                <div class="space-y-6">

                    @php
                    $groupedTools = [
                        'Development & Editors' => [
                            ['name' => 'VS Code',        'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/vscode/vscode-original.svg'],
                            ['name' => 'Android Studio', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/androidstudio/androidstudio-original.svg'],
                            ['name' => 'NetBeans',       'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/netbeans/netbeans-original.svg'],
                            ['name' => 'Git',            'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/git/git-original.svg'],
                            ['name' => 'Postman',        'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/postman/postman-original.svg'],
                            ['name' => 'Antigravity',    'icon' => asset('images/antigravity.jpg')],
                        ],
                        'Database & Servers' => [
                            ['name' => 'Laragon',        'icon' => 'https://cdn.simpleicons.org/laragon'],
                            ['name' => 'XAMPP',          'icon' => 'https://cdn.simpleicons.org/xampp'],
                            ['name' => 'pgAdmin4',       'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/postgresql/postgresql-original.svg'],
                        ],
                        'Design & Productivity' => [
                            ['name' => 'Figma',          'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/figma/figma-original.svg'],
                            ['name' => 'Canva',          'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/canva/canva-original.svg'],
                            ['name' => 'RapidMiner',     'icon' => asset('images/rapidminer.png')],
                            ['name' => 'MS Office',      'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/windows8/windows8-original.svg'],
                        ]
                    ];
                    $globalToolsIndex = 0;
                    @endphp

                    @foreach($groupedTools as $category => $items)
                    <div class="space-y-2">
                        <h4 class="text-pink-300/80 text-[11px] uppercase tracking-wider font-semibold">
                            {{ $category }}
                        </h4>
                        <div class="flex flex-wrap gap-2">
                            @foreach($items as $tool)
                            <span class="tag-pop flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium text-slate-200 bg-white/[0.06] border border-white/[0.12] hover:bg-pink-400/[0.12] hover:border-pink-400/[0.35] hover:-translate-y-1 transition-all duration-300" style="transition-delay:{{ $globalToolsIndex * 40 }}ms">
                                @if(str_starts_with($tool['icon'], 'http'))
                                    <img src="{{ $tool['icon'] }}" alt="" class="w-4 h-4 object-contain">
                                @else
                                    <i class="{{ $tool['icon'] }} text-pink-300/90 text-xs w-4 h-4 flex items-center justify-center"></i>
                                @endif
                                {{ $tool['name'] }}
                            </span>
                            @php $globalToolsIndex++; @endphp
                            @endforeach
                        </div>
                    </div>
                    @endforeach

                </div>

            </div>

        </div>
    </div>
</section>

<style>

/* ===== REVEAL CARD ===== */

.reveal-card{
    opacity:0;
    transform:translateY(35px);
    transition: opacity .7s ease, transform .7s cubic-bezier(.16,1,.3,1);
}

.reveal-card.is-visible{
    opacity:1;
    transform:translateY(0);
}

/* ===== TAG POP (muncul satu-satu) ===== */

.tag-pop{
    opacity:0;
    transform:translateY(12px) scale(.9);
    transition-property: opacity, transform, background, border-color;
    transition-duration:.5s, .5s, .3s, .3s;
    transition-timing-function: cubic-bezier(.34,1.56,.64,1);
}

.reveal-card.is-visible .tag-pop{
    opacity:1;
    transform:translateY(0) scale(1);
}

/* ===== ICON FLOAT ===== */

.icon-float{
    animation: icon-float-anim 3.5s ease-in-out infinite;
}

@keyframes icon-float-anim{
    0%, 100%{ transform:translateY(0); }
    50%{ transform:translateY(-4px); }
}

/* ===== DOT PULSE (soft skills) ===== */

.dot-pulse{
    animation: dot-pulse-anim 2s ease-in-out infinite;
}

@keyframes dot-pulse-anim{
    0%, 100%{
        box-shadow: 0 0 0 0 rgba(167,139,250,.5);
    }
    50%{
        box-shadow: 0 0 0 5px rgba(167,139,250,0);
    }
}

/* ===== SKILL BAR FILL ===== */

.skill-bar{
    transition: width 1.2s cubic-bezier(.65,0,.35,1);
}

</style>

<script>
(function () {

    const cards = document.querySelectorAll('#keahlian .reveal-card');

    const cardObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {

            const delay = entry.target.dataset.delay || 0;
            const bars  = entry.target.querySelectorAll('.skill-bar');

            if (entry.isIntersecting) {

                // ===== Masuk viewport → jalankan animasi =====
                clearTimeout(entry.target._revealTimeout);

                entry.target._revealTimeout = setTimeout(() => {
                    entry.target.classList.add('is-visible');

                    bars.forEach((bar) => {
                        setTimeout(() => {
                            bar.style.width = bar.dataset.pct + '%';
                        }, 300);
                    });

                }, delay);

            } else {

                // ===== Keluar viewport → reset supaya bisa diulang =====
                clearTimeout(entry.target._revealTimeout);

                entry.target.classList.remove('is-visible');

                bars.forEach((bar) => {
                    bar.style.width = '0%';
                });

            }

        });
    }, {
        threshold: 0.15
    });

    cards.forEach((card) => cardObserver.observe(card));

})();
</script>