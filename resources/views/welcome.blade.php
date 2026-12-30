<!DOCTYPE html>
<html lang="en" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FAGARIGID-EXE · PORTOFOLIO |</title>
<link rel="icon" type="image/jpeg" href="https://fagarigid-exe.vercel.app/images/profile.jpg?v=3">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: ui-sans-serif, system-ui, -apple-system, sans-serif;
            perspective: 1400px;
        }

        .mono {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        }

        .scene-3d {
            transform-style: preserve-3d;
        }

        .btn-3d {
            transform: translateZ(0);
            transition: transform 180ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 180ms ease, background-color 180ms ease, border-color 180ms ease;
            box-shadow: 0 6px 0 0 rgba(255, 255, 255, 0.12);
        }

        .btn-3d:hover {
            transform: translateY(-3px) translateZ(16px);
            box-shadow: 0 10px 0 0 rgba(255, 255, 255, 0.18), 0 18px 28px -12px rgba(0, 0, 0, 0.85);
        }

        .btn-3d:active {
            transform: translateY(2px) translateZ(0);
            box-shadow: 0 2px 0 0 rgba(255, 255, 255, 0.1);
        }

        @keyframes float3d {

            0%,
            100% {
                transform: perspective(1100px) rotateX(2deg) rotateY(-4deg) translateY(0px);
            }

            50% {
                transform: perspective(1100px) rotateX(-2deg) rotateY(4deg) translateY(-10px);
            }
        }

        .photo-frame-3d {
            animation: float3d 6.5s ease-in-out infinite;
            transform-style: preserve-3d;
            box-shadow:
                14px 14px 0 0 rgba(23, 23, 23, 0.95),
                15px 15px 0 1px rgba(64, 64, 64, 0.65),
                0 30px 65px -20px rgba(0, 0, 0, 0.95);
        }

        .photo-frame-3d:hover {
            animation-play-state: paused;
            transform: perspective(1100px) rotateX(var(--rx, 0deg)) rotateY(var(--ry, 0deg)) translateY(-6px) scale(1.015);
        }

        .reveal-3d {
            opacity: 0;
            transform: translate3d(0, 34px, -60px) rotateX(8deg);
            transition: opacity 650ms cubic-bezier(0.22, 1, 0.36, 1), transform 650ms cubic-bezier(0.22, 1, 0.36, 1);
        }

        .reveal-3d.is-visible {
            opacity: 1;
            transform: translate3d(0, 0, 0) rotateX(0deg);
        }

        @media (prefers-reduced-motion: reduce) {

            .photo-frame-3d,
            .reveal-3d,
            .btn-3d {
                animation: none !important;
                transition: none !important;
                opacity: 1 !important;
                transform: none !important;
            }
        }
    </style>
</head>

<body class="bg-neutral-950 text-neutral-100 antialiased selection:bg-white selection:text-neutral-950">
    <div class="min-h-screen flex flex-col scene-3d">
        <header class="border-b border-neutral-800/90 sticky top-0 z-20 bg-neutral-950/90 backdrop-blur">
            <div class="max-w-5xl mx-auto px-6 h-16 flex items-center justify-between">
                <a href="{{ url('/') }}"
                    class="mono text-sm tracking-wider font-semibold flex items-center gap-2.5 hover:translate-x-0.5 transition">
                    <span
                        class="inline-flex h-7 w-7 items-center justify-center border border-neutral-700 bg-neutral-900 text-xs shadow-[0_3px_0_0_rgba(255,255,255,0.12)]">EXE</span>
                    <span>FAGARIGID.exe</span>
                </a>
                <nav class="flex items-center gap-6 text-sm text-neutral-400">
                    <a href="{{ url('/') }}" class="text-white">Home</a>
                    <a href="{{ url('/portofolio') }}" class="hover:text-white hover:-translate-y-0.5 transition">MY
                        PROJECT</a>
                </nav>
            </div>
        </header>

        <main class="flex-1 flex items-center">
            <section class="w-full max-w-5xl mx-auto px-6 py-20">
                <div class="grid md:grid-cols-12 gap-10 items-center">
                    <div class="md:col-span-7 scene-3d">
                        <p class="mono text-xs uppercase tracking-[0.22em] text-neutral-400 mb-4 reveal-3d">
                            FAGARIGID.EXE
                        </p>
                        <h1 class="text-4xl sm:text-6xl font-bold tracking-tight text-white reveal-3d">
                            Muhammad Faridz Maulana
                        </h1>
                        <p class="mt-3 text-lg sm:text-xl text-neutral-400 reveal-3d">
                            <span class="text-neutral-200 font-medium">FAGARIGID</span> · Developer · Programmer · Entrepreneur
                        </p>
                        <p class="mt-6 max-w-2xl text-neutral-300 leading-relaxed reveal-3d">
                            S1 Teknik Informatika student at Universitas Islam Sumatera Barat. Building web
                            applications,
                            backend systems, database integrations, and co-founding <strong class="text-white">PT
                                KORODOI
                                (KD)</strong>
                            with Abdul Aziz.
                        </p>
                        <div class="mt-8 flex flex-wrap gap-3 reveal-3d">
                            <a href="https://github.com/fagarigidexe" target="_blank" rel="noopener"
                                class="btn-3d px-5 py-2.5 bg-white text-neutral-950 text-sm font-semibold hover:bg-neutral-200">
                                GitHub @fagarigidexe
                            </a>
                            <a href="{{ url('/portofolio') }}"
                                class="btn-3d px-5 py-2.5 border border-neutral-700 text-neutral-200 text-sm hover:border-neutral-400 bg-neutral-950">
                                Portofolio
                            </a>
                        </div>
                    </div>

                    <div class="md:col-span-5 reveal-3d">
                        <div data-tilt="10"
                            class="photo-frame-3d aspect-square w-full max-w-sm mx-auto border border-neutral-700/90 bg-neutral-900/60 overflow-hidden relative flex items-center justify-center">
                            <img src="{{ asset('images/profile.jpg?v=3') }}" alt="Muhammad Faridz Maulana"
                                class="w-full h-full object-cover"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div
                                class="hidden flex-col items-center justify-center text-center p-6 mono text-xs text-neutral-500">
                                <span>FOTO KAMU</span>
                                <span class="mt-1 text-neutral-600">public/images/profile.jpg</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-neutral-900 py-6 text-center mono text-xs text-neutral-500">
            FAGARIGID.exe · SYSTEM ONLINE · {{ date('Y') }}
        </footer>
    </div>

    <script>
        (function() {
            const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const reveals = document.querySelectorAll('.reveal-3d');
            if (prefersReduced || !('IntersectionObserver' in window)) {
                reveals.forEach((el) => el.classList.add('is-visible'));
            } else {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry, idx) => {
                        if (entry.isIntersecting) {
                            setTimeout(() => entry.target.classList.add('is-visible'), idx * 70);
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.12
                });
                reveals.forEach((el) => observer.observe(el));
            }
            if (!prefersReduced) {
                document.querySelectorAll('[data-tilt]').forEach((el) => {
                    const maxDeg = parseFloat(el.getAttribute('data-tilt')) || 7;
                    el.addEventListener('mousemove', (e) => {
                        const rect = el.getBoundingClientRect();
                        const px = (e.clientX - rect.left) / rect.width - 0.5;
                        const py = (e.clientY - rect.top) / rect.height - 0.5;
                        el.style.setProperty('--ry', (px * maxDeg * 2).toFixed(2) + 'deg');
                        el.style.setProperty('--rx', (-py * maxDeg * 2).toFixed(2) + 'deg');
                        el.style.setProperty('--tz', '12px');
                    });
                    el.addEventListener('mouseleave', () => {
                        el.style.removeProperty('--ry');
                        el.style.removeProperty('--rx');
                        el.style.removeProperty('--tz');
                    });
                });
            }
        })();
    </script>
</body>

</html>
