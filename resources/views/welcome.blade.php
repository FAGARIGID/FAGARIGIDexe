<!DOCTYPE html>
<html lang="en" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FAGARIGID-EXE — PORTOFOLIO | PT KORODOI</title>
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

        .tilt-3d {
            transform-style: preserve-3d;
            transform: perspective(1100px) rotateX(var(--rx, 0deg)) rotateY(var(--ry, 0deg)) translateZ(var(--tz, 0px));
            transition: transform 240ms cubic-bezier(0.22, 1, 0.36, 1), border-color 240ms ease, box-shadow 240ms ease;
            box-shadow: 0 18px 40px -22px rgba(0, 0, 0, 0.9);
            will-change: transform;
        }

        .tilt-3d:hover {
            box-shadow: 0 28px 60px -20px rgba(0, 0, 0, 0.95), 0 0 0 1px rgba(255, 255, 255, 0.14);
        }

        .depth-lift {
            transform: translateZ(26px);
            transition: transform 240ms cubic-bezier(0.22, 1, 0.36, 1);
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
            0%, 100% {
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
            .tilt-3d,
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
                <a href="#" class="mono text-sm tracking-wider font-semibold flex items-center gap-2.5 hover:translate-x-0.5 transition">
                    <span class="inline-flex h-7 w-7 items-center justify-center border border-neutral-700 bg-neutral-900 text-xs shadow-[0_3px_0_0_rgba(255,255,255,0.12)]">KD</span>
                    <span>FAGARIGID.exe</span>
                </a>
                <nav class="flex items-center gap-6 text-sm text-neutral-400">
                    <a href="#about" class="hover:text-white hover:-translate-y-0.5 transition">About</a>
                    <a href="#stack" class="hover:text-white hover:-translate-y-0.5 transition">Stack</a>
                    <a href="#projects" class="hover:text-white hover:-translate-y-0.5 transition">Projects</a>
                    <a href="#korodoi" class="hover:text-white hover:-translate-y-0.5 transition">PT KORODOI</a>
                </nav>
            </div>
        </header>

        <main class="flex-1">
            <section class="max-w-5xl mx-auto px-6 pt-16 pb-16 border-b border-neutral-900">
                <div class="grid md:grid-cols-12 gap-10 items-center">
                    <div class="md:col-span-7 scene-3d">
                        <p class="mono text-xs uppercase tracking-[0.22em] text-neutral-400 mb-4 reveal-3d">
                            SYSTEM ONLINE • 95–105+ WPM • LARAVEL &amp; BACKEND
                        </p>
                        <h1 class="text-4xl sm:text-6xl font-bold tracking-tight text-white reveal-3d">
                            Muhammad Faridz Maulana
                        </h1>
                        <p class="mt-3 text-lg sm:text-xl text-neutral-400 reveal-3d">
                            <span class="text-neutral-200 font-medium">FAGARIGID</span> — Developer • Programmer • Entrepreneur
                        </p>
                        <p class="mt-6 max-w-2xl text-neutral-300 leading-relaxed reveal-3d">
                            S1 Teknik Informatika student at Universitas Islam Sumatera Barat. Building web applications,
                            backend systems, database integrations, and co-founding <strong class="text-white">PT KORODOI
                                (KD)</strong>
                            with Abdul Aziz.
                        </p>
                        <div class="mt-8 flex flex-wrap gap-3 reveal-3d">
                            <a href="https://github.com/FAGARIGID" target="_blank" rel="noopener"
                                class="btn-3d px-5 py-2.5 bg-white text-neutral-950 text-sm font-semibold hover:bg-neutral-200">
                                GitHub @FAGARIGID
                            </a>
                            <a href="#projects"
                                class="btn-3d px-5 py-2.5 border border-neutral-700 text-neutral-200 text-sm hover:border-neutral-400 bg-neutral-950">
                                View Projects
                            </a>
                        </div>
                    </div>

                    <div class="md:col-span-5 reveal-3d">
                        <div data-tilt="10"
                            class="photo-frame-3d aspect-square w-full max-w-sm mx-auto border border-neutral-700/90 bg-neutral-900/60 overflow-hidden relative flex items-center justify-center">
                            <img src="{{ asset('images/profile.jpg') }}" alt="Muhammad Faridz Maulana"
                                class="w-full h-full object-cover"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="hidden flex-col items-center justify-center text-center p-6 mono text-xs text-neutral-500">
                                <span>FOTO KAMU</span>
                                <span class="mt-1 text-neutral-600">public/images/profile.jpg</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="about"
                class="max-w-5xl mx-auto px-6 py-16 border-b border-neutral-900 grid md:grid-cols-2 gap-10">
                <div class="reveal-3d">
                    <h2 class="mono text-xs uppercase tracking-widest text-neutral-400 mb-4">Profile</h2>
                    <dl class="divide-y divide-neutral-900 border-t border-b border-neutral-900 text-sm">
                        <div class="py-3 flex justify-between gap-4 hover:translate-x-1.5 transition">
                            <dt class="text-neutral-500">Full Name</dt>
                            <dd class="text-neutral-200 text-right">Muhammad Faridz Maulana</dd>
                        </div>
                        <div class="py-3 flex justify-between gap-4 hover:translate-x-1.5 transition">
                            <dt class="text-neutral-500">Birth</dt>
                            <dd class="text-neutral-200 text-right">Batam, 27 December 2003</dd>
                        </div>
                        <div class="py-3 flex justify-between gap-4 hover:translate-x-1.5 transition">
                            <dt class="text-neutral-500">University</dt>
                            <dd class="text-neutral-200 text-right">Universitas Islam Sumatera Barat</dd>
                        </div>
                        <div class="py-3 flex justify-between gap-4 hover:translate-x-1.5 transition">
                            <dt class="text-neutral-500">Major</dt>
                            <dd class="text-neutral-200 text-right">S1 Teknik Informatika</dd>
                        </div>
                        <div class="py-3 flex justify-between gap-4 hover:translate-x-1.5 transition">
                            <dt class="text-neutral-500">Typing Speed</dt>
                            <dd class="mono text-neutral-200 text-right">95–105+ WPM</dd>
                        </div>
                    </dl>
                </div>

                <div class="reveal-3d">
                    <h2 class="mono text-xs uppercase tracking-widest text-neutral-400 mb-4">Education</h2>
                    <ul class="space-y-2.5 text-sm text-neutral-300">
                        <li data-tilt="5" class="tilt-3d flex justify-between border border-neutral-900 bg-neutral-900/40 px-4 py-2.5">
                            <span class="text-neutral-500">University</span>
                            <span>Universitas Islam Sumatera Barat</span>
                        </li>
                        <li data-tilt="5" class="tilt-3d flex justify-between border border-neutral-900 bg-neutral-900/40 px-4 py-2.5">
                            <span class="text-neutral-500">Senior High</span>
                            <span>MAN 3 Kota Padang</span>
                        </li>
                        <li data-tilt="5" class="tilt-3d flex justify-between border border-neutral-900 bg-neutral-900/40 px-4 py-2.5">
                            <span class="text-neutral-500">Junior High</span>
                            <span>SMP Angkasa Lanud Sutan Sjahrir • SMP Al-Azhar</span>
                        </li>
                        <li data-tilt="5" class="tilt-3d flex justify-between border border-neutral-900 bg-neutral-900/40 px-4 py-2.5">
                            <span class="text-neutral-500">Elementary</span>
                            <span>SD Negeri 005 Lubuk Baja, Batam</span>
                        </li>
                        <li data-tilt="5" class="tilt-3d flex justify-between border border-neutral-900 bg-neutral-900/40 px-4 py-2.5">
                            <span class="text-neutral-500">Kindergarten</span>
                            <span>TK Hang Tuah, Batam</span>
                        </li>
                    </ul>
                </div>
            </section>

            <section id="stack" class="max-w-5xl mx-auto px-6 py-16 border-b border-neutral-900">
                <h2 class="mono text-xs uppercase tracking-widest text-neutral-400 mb-6 reveal-3d">Technical Stack</h2>
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div data-tilt="8" class="tilt-3d reveal-3d border border-neutral-800 bg-neutral-900/30 p-5">
                        <div class="mono text-xs text-neutral-500 mb-2 depth-lift">LANGUAGES</div>
                        <p class="text-white font-medium depth-lift">PHP, Python, Lua, Java</p>
                        <p class="mt-2 text-xs text-neutral-400 depth-lift">Backend APIs, automation scripts, and core OOP logic.</p>
                    </div>
                    <div data-tilt="8" class="tilt-3d reveal-3d border border-neutral-800 bg-neutral-900/30 p-5">
                        <div class="mono text-xs text-neutral-500 mb-2 depth-lift">FRAMEWORKS</div>
                        <p class="text-white font-medium depth-lift">Laravel, CodeIgniter 3</p>
                        <p class="mt-2 text-xs text-neutral-400 depth-lift">MVC architecture, routing, Blade views, and database integration.</p>
                    </div>
                    <div data-tilt="8" class="tilt-3d reveal-3d border border-neutral-800 bg-neutral-900/30 p-5">
                        <div class="mono text-xs text-neutral-500 mb-2 depth-lift">CLOUD &amp; DEPLOY</div>
                        <p class="text-white font-medium depth-lift">Vercel, InfinityFree, GitHub</p>
                        <p class="mt-2 text-xs text-neutral-400 depth-lift">Serverless PHP deployments, Git workflows, and web hosting.</p>
                    </div>
                </div>
            </section>

            <section id="projects" class="max-w-5xl mx-auto px-6 py-16 border-b border-neutral-900">
                <h2 class="mono text-xs uppercase tracking-widest text-neutral-400 mb-6 reveal-3d">Repositories &amp; Builds</h2>
                <div class="grid md:grid-cols-2 gap-4">
                    <a href="https://github.com/FAGARIGID/QRASANUSANTARA" target="_blank" rel="noopener" data-tilt="8"
                        class="tilt-3d reveal-3d block border border-neutral-800 bg-neutral-900/30 p-6 hover:border-neutral-500">
                        <div class="flex items-center justify-between depth-lift">
                            <span class="font-semibold text-white">QRASANUSANTARA</span>
                            <span class="mono text-xs text-neutral-400">Laravel</span>
                        </div>
                        <p class="mt-2 text-sm text-neutral-400 depth-lift">
                            Web application deployed on Vercel with serverless PHP routing.
                        </p>
                    </a>
                    <a href="https://github.com/FAGARIGID/FAGARIGIDexe" target="_blank" rel="noopener" data-tilt="8"
                        class="tilt-3d reveal-3d block border border-neutral-800 bg-neutral-900/30 p-6 hover:border-neutral-500">
                        <div class="flex items-center justify-between depth-lift">
                            <span class="font-semibold text-white">FAGARIGIDexe</span>
                            <span class="mono text-xs text-neutral-400">vercel-php@0.7.1</span>
                        </div>
                        <p class="mt-2 text-sm text-neutral-400 depth-lift">
                            Personal developer portfolio &amp; deployment sandbox.
                        </p>
                    </a>
                </div>
            </section>

            <section id="korodoi" class="max-w-5xl mx-auto px-6 py-16">
                <div data-tilt="5" class="tilt-3d reveal-3d border border-neutral-800 bg-neutral-900/50 p-8">
                    <div class="mono text-xs uppercase tracking-widest text-neutral-400 depth-lift">Business &amp; Entrepreneurship</div>
                    <h2 class="mt-2 text-2xl font-bold text-white depth-lift">PT KORODOI (KD)</h2>
                    <p class="mt-3 text-neutral-300 leading-relaxed max-w-3xl depth-lift">
                        Started together with partner <strong class="text-white">Abdul Aziz</strong>. The name KORODOI
                        was introduced by Abdul Aziz and became the foundation for building all-in-one digital
                        solutions.
                    </p>
                    <p class="mt-4 mono text-xs text-neutral-400 depth-lift">
                        LEARNING • CODING • CREATING • EXPLORING — THINK DIFFERENTLY. CODE DIFFERENTLY.
                    </p>
                </div>
            </section>
        </main>

        <footer class="border-t border-neutral-900 py-6 text-center mono text-xs text-neutral-500">
            FAGARIGID.exe — SYSTEM ONLINE • {{ date('Y') }}
        </footer>
    </div>

    <script>
        (function () {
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
                }, { threshold: 0.12 });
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