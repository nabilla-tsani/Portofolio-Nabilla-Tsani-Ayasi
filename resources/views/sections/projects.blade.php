<section id="projects" class="py-20 px-8 lg:px-20 overflow-hidden">
    <div class="max-w-7xl mx-auto">

        <div class="text-center mb-4">
            <span class="tracking-[0.2em] uppercase text-[10px] sm:text-xs font-bold" style="color:#a5b4fc;">My Project's</span>
            <h2 class="text-2xl sm:text-3xl font-bold text-white mt-1 sm:mt-2">Portofolio Proyek</h2>
        </div>

        @php
        // PERUBAHAN: Mengubah gradien & warna background dasar kartu agar sesuai dengan nuansa gelap kebiruan di gambar
        $cards = [
            [
                'id'    => 0,
                'title' => 'Sistem dan Data',
                'icon'  => 'fa-database',
                'accent'=> '#818cf8',
                'grad'  => 'linear-gradient(145deg, rgba(30, 41, 59, 0.7), rgba(15, 23, 42, 0.4))',
                'route' => 'sections.data',
            ],
            [
                'id'    => 1,
                'title' => 'Web and Mobile Development',
                'icon'  => 'fa-code',
                'accent'=> '#a78bfa',
                'grad'  => 'linear-gradient(145deg, rgba(30, 41, 59, 0.7), rgba(15, 23, 42, 0.4))',
                'route' => 'sections.web',
            ],
            [
                'id'    => 2,
                'title' => 'UI/UX dan Desain Grafis',
                'icon'  => 'fa-pen-ruler',
                'accent'=> '#c084fc',
                'grad'  => 'linear-gradient(145deg, rgba(30, 41, 59, 0.7), rgba(15, 23, 42, 0.4))',
                'route' => 'sections.ui',
            ],
        ];
        @endphp

        {{-- Stage --}}
        <div id="sc-stage">

            @foreach($cards as $card)
            <div
                class="sc-card"
                id="sc-card-{{ $card['id'] }}"
                data-id="{{ $card['id'] }}"
                data-route="{{ route($card['route']) }}"
                style="
                    background:{{ $card['grad'] }};
                "
            >
                {{-- Glow blob --}}
                <div class="sc-glow-blob" style="background:{{ $card['accent'] }};"></div>

                {{-- Illustration area --}}
                <div class="sc-illu">

                    @if($card['id'] === 0)
                    {{-- Data illustration --}}
                    <img
                        src="{{ asset('images/sistem.png') }}"
                        alt="Web & Mobile"
                        class="w-full h-full object-contain pt-6 sm:pt-10 p-3"
                    />

                    @elseif($card['id'] === 1)
                    {{-- Web/Mobile illustration --}}
                    <img
                        src="{{ asset('images/webmob.png') }}"
                        alt="Web & Mobile"
                        class="w-full h-full object-contain pt-6 sm:pt-10 p-3"
                    />

                    @else
                    {{-- UI/UX illustration --}}
                    <img
                        src="{{ asset('images/ui.png') }}"
                        alt="Web & Mobile"
                        class="w-full h-full object-contain pt-6 sm:pt-10 p-3"
                    />
                    @endif

                </div>

                {{-- Footer label --}}
                <div class="sc-footer">
                    <div style="display:flex; align-items:center; gap:9px; margin-bottom:3px;">
                        <div class="sc-footer-icon-wrap" style="background:{{ $card['accent'] }}28; border:1px solid {{ $card['accent'] }}45;">
                            <i class="fa-solid {{ $card['icon'] }} sc-footer-icon" style="color:{{ $card['accent'] }};"></i>
                        </div>
                        <p class="sc-footer-title">{{ $card['title'] }}</p>
                    </div>
                </div>

            </div>
            @endforeach

        </div>

        {{-- Controls --}}
        <div style="display:flex; justify-content:center; align-items:center; gap:16px; margin-top:4px;">
            <button id="sc-prev" class="sc-control-btn"
                onmouseover="this.style.background='rgba(129,140,248,0.28)'"
                onmouseout="this.style.background='rgba(129,140,248,0.12)'"
                aria-label="Sebelumnya"
            >&#8592;</button>

            <div style="display:flex; gap:7px; align-items:center;" id="sc-dots">
                @foreach($cards as $card)
                <button
                    class="sc-dot-btn"
                    data-idx="{{ $card['id'] }}"
                    style="height:7px; border:none; cursor:pointer; border-radius:4px; transition:all .3s; padding:0;"
                    aria-label="Kartu {{ $loop->iteration }}"
                ></button>
                @endforeach
            </div>

            <button id="sc-next" class="sc-control-btn"
                onmouseover="this.style.background='rgba(129,140,248,0.28)'"
                onmouseout="this.style.background='rgba(129,140,248,0.12)'"
                aria-label="Berikutnya"
            >&#8594;</button>
        </div>

    </div>
</section>

<style>
#sc-stage {
    position: relative;
    height: 270px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-top: 10px;
}

.sc-card {
    position: absolute;
    width: 210px;
    height: 210px;
    border-radius: 16px;
    border: 1px solid rgba(255,255,255,0.15);
    overflow: hidden;
    cursor: pointer;
    will-change: transform, opacity;
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
}

.sc-glow-blob {
    position: absolute;
    top: -30px;
    right: -30px;
    width: 100px;
    height: 100px;
    border-radius: 50%;
    opacity: .15;
    filter: blur(30px);
    pointer-events: none;
}

.sc-illu {
    flex: 1;
    height: 140px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}

.sc-footer {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 10px 12px;
    border-top: 1px solid rgba(255,255,255,0.1);
    background: rgba(15, 23, 42, 0.85);
}

.sc-footer-icon-wrap {
    width: 22px;
    height: 22px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.sc-footer-icon {
    font-size: 10px;
}

.sc-footer-title {
    font-size: 11px;
    font-weight: 700;
    color: #f1f5f9;
    margin: 0;
    line-height: 1.2;
}

.sc-control-btn {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    border: 1px solid rgba(129,140,248,0.4);
    background: rgba(129,140,248,0.12);
    color: #fff;
    font-size: 14px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background .2s;
}

@media (min-width: 640px) {
    #sc-stage {
        height: 340px;
        margin-top: 0;
    }

    .sc-card {
        width: 280px;
        height: 280px;
        border-radius: 22px;
    }

    .sc-glow-blob {
        top: -40px;
        right: -40px;
        width: 160px;
        height: 160px;
        filter: blur(40px);
    }

    .sc-illu {
        height: 200px;
    }

    .sc-footer {
        padding: 14px 18px;
    }

    .sc-footer-icon-wrap {
        width: 28px;
        height: 28px;
        border-radius: 8px;
    }

    .sc-footer-icon {
        font-size: 12px;
    }

    .sc-footer-title {
        font-size: 14px;
    }

    .sc-control-btn {
        width: 40px;
        height: 40px;
        font-size: 18px;
    }
}
</style>

    </div>
</section>


<script>
(function () {
    var N      = 3;
    var active = 0;

    function getSlots() {
        var isMobile = window.innerWidth < 640;
        return isMobile ? [
            { x: -95, y: 0,  scale: 0.75, opacity: 0.7, z: 1, rotate: 0 },
            { x: 0,   y: 0,  scale: 1,    opacity: 1,   z: 3, rotate: 0 },
            { x: 95,  y: 0,  scale: 0.75, opacity: 0.7, z: 1, rotate: 0 },
        ] : [
            { x: -220, y: 0,  scale: 0.85, opacity: 0.9, z: 1, rotate: 0 },
            { x: 0,    y: 0,  scale: 1,    opacity: 1,   z: 3, rotate: 0 },
            { x: 220,  y: 0,  scale: 0.85, opacity: 0.7, z: 1, rotate: 0 },
        ];
    }

    var cards = Array.from(document.querySelectorAll('.sc-card'));
    var dots  = Array.from(document.querySelectorAll('.sc-dot-btn'));

    function slotOf(cardIdx) {
        return ((cardIdx - active) % N + N) % N;
    }

    function applySlot(card, s, animated) {
        card.style.transition = animated
            ? 'transform 0.48s cubic-bezier(.4,0,.2,1), opacity 0.48s cubic-bezier(.4,0,.2,1)'
            : 'none';
        card.style.transform  = 'translateX(' + s.x + 'px) translateY(' + s.y + 'px) scale(' + s.scale + ') rotate(' + s.rotate + 'deg)';
        card.style.opacity    = s.opacity;
        card.style.zIndex     = s.z;
        card.style.pointerEvents = s.z === 3 ? 'auto' : 'auto';
    }

    function render(animated) {
        var slots = getSlots();
        cards.forEach(function (card, i) {
            applySlot(card, slots[slotOf(i)], animated);
        });
        dots.forEach(function (dot, i) {
            var isActive = i === active;
            dot.style.background = isActive ? '#818cf8' : 'rgba(255,255,255,0.25)';
            dot.style.width      = isActive ? '22px' : '7px';
        });
    }

    function go(dir) {
        active = ((active + dir) % N + N) % N;
        render(true);
    }

    document.getElementById('sc-prev').addEventListener('click', function () { go(-1); });
    document.getElementById('sc-next').addEventListener('click', function () { go(1);  });

    dots.forEach(function (dot, i) {
        dot.addEventListener('click', function () {
            if (i !== active) { active = i; render(true); }
        });
    });

    var clickBlocked = false;
    cards.forEach(function (card, i) {
        card.addEventListener('click', function (e) {
            var slot = slotOf(i);
            if (slot === 1) {
                if (!clickBlocked) {
                    window.location.href = card.dataset.route;
                }
            } else {
                go(slot === 0 ? -1 : 1);
            }
        });
    });

    // Swipe touch
    var startX = 0;
    var stage  = document.getElementById('sc-stage');
    stage.addEventListener('touchstart', function (e) {
        startX = e.touches[0].clientX;
        clickBlocked = false;
    }, { passive: true });
    stage.addEventListener('touchend', function (e) {
        var dx = e.changedTouches[0].clientX - startX;
        if (Math.abs(dx) > 40) {
            clickBlocked = true;
            go(dx < 0 ? 1 : -1);
        }
    }, { passive: true });

    // Mouse drag
    var dragStartX = 0;
    var dragging   = false;
    stage.addEventListener('mousedown', function (e) {
        dragStartX   = e.clientX;
        dragging     = true;
        clickBlocked = false;
    });
    document.addEventListener('mousemove', function (e) {
        if (dragging && Math.abs(e.clientX - dragStartX) > 8) clickBlocked = true;
    });
    document.addEventListener('mouseup', function (e) {
        if (!dragging) return;
        dragging = false;
        var dx = e.clientX - dragStartX;
        if (Math.abs(dx) > 50) go(dx < 0 ? 1 : -1);
    });

    // ==========================================
    // TAMBAHAN BARU: Fitur Scroll Wheel / Trackpad
    // ==========================================
    var lastScrollTime = 0;
    var scrollThreshold = 40; // Sensitivitas ambang batas delta scroll

    stage.addEventListener('wheel', function (e) {
        var currentTime = new Date().getTime();
        
        // Cek deltaX (geser horizontal trackpad) atau deltaY (scroll wheel vertical biasa)
        var delta = Math.abs(e.deltaX) > Math.abs(e.deltaY) ? e.deltaX : e.deltaY;

        // Beri jeda waktu (cooldown 500ms) agar tidak langsung melompati banyak kartu saat discroll
        if (currentTime - lastScrollTime > 500) {
            if (Math.abs(delta) > scrollThreshold) {
                e.preventDefault(); // Mencegah window default scrolling jika sedang fokus di area ini
                if (delta > 0) {
                    go(1);  // Scroll ke kanan / berikutnya
                } else {
                    go(-1); // Scroll ke kiri / sebelumnya
                }
                lastScrollTime = currentTime;
            }
        } else {
            // Tetap matikan default action selama masa tunggu scroll aktif agar halaman tidak ikut naik turun liar
            if (Math.abs(delta) > scrollThreshold) {
                e.preventDefault();
            }
        }
    }, { passive: false }); // Wajib false agar e.preventDefault() bekerja dengan baik


    // ==========================================
    // Efek Hover untuk SELURUH kartu
    // ==========================================
    cards.forEach(function (card, i) {
        card.addEventListener('mouseenter', function () {
            var slot = slotOf(i);
            var s = getSlots()[slot]; 
            
            card.style.transition = 'transform 0.2s ease-out, opacity 0.48s cubic-bezier(.4,0,.2,1)';
            card.style.transform  = 'translateX(' + s.x + 'px) translateY(' + (s.y - 4) + 'px) scale(' + s.scale + ') rotate(' + s.rotate + 'deg)';
        });

        card.addEventListener('mouseleave', function () {
            var slot = slotOf(i);
            var s = getSlots()[slot]; 
            
            card.style.transition = 'transform 0.2s ease-out, opacity 0.48s cubic-bezier(.4,0,.2,1)';
            card.style.transform  = 'translateX(' + s.x + 'px) translateY(' + s.y + 'px) scale(' + s.scale + ') rotate(' + s.rotate + 'deg)';
        });
    });

    window.addEventListener('resize', function () {
        render(false);
    });

    render(false);
})();
</script>