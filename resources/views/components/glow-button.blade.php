@props([
    'href' => null,
    'trigger' => 'always',
    'duration' => 5.4,
    'color1' => '#ff0108',
    'color2' => '#ff7a18',
])

@php
    $buttonId = 'glow-button-' . str()->random(8);
@endphp

@if ($href)
    <a
        {{ $attributes->merge(['id' => $buttonId, 'class' => 'glow-button', 'href' => $href]) }}
        data-glow-trigger="{{ $trigger }}"
        data-glow-duration="{{ $duration }}"
        data-glow-color1="{{ $color1 }}"
        data-glow-color2="{{ $color2 }}"
    >
        <span class="glow-button__label">{{ $slot }}</span>
        <span class="glow-fx glow-fx--haze" aria-hidden="true"></span>
        <span class="glow-fx glow-fx--bloom" aria-hidden="true"></span>
        <span class="glow-fx glow-fx--crisp" aria-hidden="true"></span>
    </a>
@else
    <button
        {{ $attributes->merge(['id' => $buttonId, 'class' => 'glow-button', 'type' => 'button']) }}
        data-glow-trigger="{{ $trigger }}"
        data-glow-duration="{{ $duration }}"
        data-glow-color1="{{ $color1 }}"
        data-glow-color2="{{ $color2 }}"
    >
        <span class="glow-button__label">{{ $slot }}</span>
        <span class="glow-fx glow-fx--haze" aria-hidden="true"></span>
        <span class="glow-fx glow-fx--bloom" aria-hidden="true"></span>
        <span class="glow-fx glow-fx--crisp" aria-hidden="true"></span>
    </button>
@endif

@pushOnce('scripts')
    <script>
        (() => {
            const frames = 163;
            const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

            const frameToAngle = (points, lap = 0) => {
                const p = [
                    ...points.slice(-2).map(([x, y]) => [x - frames, y - lap]),
                    ...points,
                    ...points.slice(0, 2).map(([x, y]) => [x + frames, y + lap]),
                ];

                const h = p.slice(0, -1).map((_, i) => p[i + 1][0] - p[i][0]);
                const d = p.slice(0, -1).map((_, i) => (p[i + 1][1] - p[i][1]) / h[i]);
                const m = p.map((_, i) => {
                    if (i === 0) return d[0];
                    if (i === p.length - 1) return d[d.length - 1];
                    if (d[i - 1] * d[i] <= 0) return 0;
                    return (3 * (h[i - 1] + h[i])) /
                        ((2 * h[i] + h[i - 1]) / d[i - 1] + (h[i] + 2 * h[i - 1]) / d[i]);
                });

                return (x) => {
                    let i = 0;
                    while (i < p.length - 2 && p[i + 1][0] <= x) i++;
                    const t = (x - p[i][0]) / h[i];
                    const t2 = t * t;
                    const t3 = t2 * t;

                    return (2 * t3 - 3 * t2 + 1) * p[i][1] +
                        (t3 - 2 * t2 + t) * h[i] * m[i] +
                        (-2 * t3 + 3 * t2) * p[i + 1][1] +
                        (t3 - t2) * h[i] * m[i + 1];
                };
            };

            const whiteTrack = [[0, 10], [12, 15], [20, 33], [30, 87], [40, 166], [48, 206], [56, 274], [62, 351], [66, 363], [70, 381], [80, 513], [88, 567], [96, 630], [104, 689], [110, 707], [124, 716], [140, 722], [152, 727]];
            const leadTrack = [[0, 89], [16, 91], [24, 88], [32, 76], [40, 64], [48, 60], [56, 56], [64, 49], [72, 47], [80, 46], [88, 38], [96, 26], [110, 30], [140, 42], [148, 46], [152, 62], [156, 80], [160, 90]];
            const whiteAngle = frameToAngle(whiteTrack, 720);
            const leadAngle = frameToAngle(leadTrack);

            const paint = (angle, lead, color1, color2) => {
                const a = ((angle % 360) + 360) % 360;
                const b = ((angle + lead % 360) + 360) % 360;

                return [
                    `conic-gradient(from 0deg, transparent 0deg ${a - 15}deg, ${color1} ${a - 12}deg ${a - 5}deg, #ffffff ${a - 2}deg ${a + 5}deg, ${color2} ${b - 8}deg ${b + 8}deg, transparent ${b + 15}deg 360deg)`,
                ].join('');
            };

            const initialized = new WeakSet();

            document.querySelectorAll('[data-glow-trigger]').forEach((button) => {
                if (initialized.has(button)) return;
                initialized.add(button);

                let frame = 0;
                let raf = 0;
                let visible = true;
                let active = button.dataset.glowTrigger === 'always';
                const duration = Math.max(1, Number(button.dataset.glowDuration) || 5.4);
                const color1 = button.dataset.glowColor1 || '#ff0108';
                const color2 = button.dataset.glowColor2 || '#ff7a18';

                const draw = (time = 0) => {
                    if (!active || reducedMotion.matches || !visible) {
                        button.style.setProperty('--glow-arcs', `conic-gradient(from 0deg, ${color1} 0deg, #fff 8deg, ${color2} 16deg, transparent 28deg 360deg)`);
                        return;
                    }

                    frame = ((time / (duration * 1000)) * frames) % frames;
                    const glowFrame = (frame + frames) % frames;
                    const angle = whiteAngle(glowFrame);
                    const lead = leadAngle(glowFrame);
                    button.style.setProperty('--glow-arcs', paint(angle, lead, color1, color2));
                    raf = requestAnimationFrame(draw);
                };

                const stop = () => {
                    cancelAnimationFrame(raf);
                    draw();
                };

                const play = () => {
                    active = true;
                    cancelAnimationFrame(raf);
                    raf = requestAnimationFrame(draw);
                };

                if (button.dataset.glowTrigger === 'hover') {
                    button.addEventListener('mouseenter', play);
                    button.addEventListener('mouseleave', () => {
                        active = false;
                        stop();
                    });
                    button.addEventListener('focus', play);
                    button.addEventListener('blur', () => {
                        active = false;
                        stop();
                    });
                }

                if ('IntersectionObserver' in window) {
                    const observer = new IntersectionObserver((entries) => {
                        visible = entries[0]?.isIntersecting !== false;
                        if (visible && active) play();
                        else stop();
                    }, { threshold: 0.12 });
                    observer.observe(button);
                }

                if ('ResizeObserver' in window) {
                    const observer = new ResizeObserver(() => draw());
                    observer.observe(button);
                }

                if (reducedMotion.addEventListener) {
                    reducedMotion.addEventListener('change', () => active ? play() : stop());
                }

                draw(performance.now());
            });
        })();
    </script>
@endpushOnce
