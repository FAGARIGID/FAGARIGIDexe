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
        }

        .mono {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        }
    </style>
</head>

<body class="bg-neutral-950 text-neutral-100 antialiased selection:bg-white selection:text-neutral-950">
    <div class="min-h-screen flex flex-col">
        <!-- Top Bar -->
        <header class="border-b border-neutral-800/90 sticky top-0 z-20 bg-neutral-950/90 backdrop-blur">
            <div class="max-w-5xl mx-auto px-6 h-16 flex items-center justify-between">
                <a href="#" class="mono text-sm tracking-wider font-semibold flex items-center gap-2.5">
                    <span
                        class="inline-flex h-7 w-7 items-center justify-center border border-neutral-700 bg-neutral-900 text-xs">KD</span>
                    <span>FAGARIGID.exe</span>
                </a>
                <nav class="flex items-center gap-6 text-sm text-neutral-400">
                    <a href="#about" class="hover:text-white transition">About</a>
                    <a href="#stack" class="hover:text-white transition">Stack</a>
                    <a href="#projects" class="hover:text-white transition">Projects</a>
                    <a href="#korodoi" class="hover:text-white transition">PT KORODOI</a>
                </nav>
            </div>
        </header>

        <main class="flex-1">
            <!-- Hero -->
            <section class="max-w-5xl mx-auto px-6 pt-20 pb-16 border-b border-neutral-900">
                <p class="mono text-xs uppercase tracking-[0.22em] text-neutral-400 mb-4">
                    SYSTEM ONLINE • 95–105+ WPM • LARAVEL &amp; BACKEND
                </p>
                <h1 class="text-4xl sm:text-6xl font-bold tracking-tight text-white">
                    Muhammad Faridz Maulana
                </h1>
                <p class="mt-3 text-lg sm:text-xl text-neutral-400">
                    <span class="text-neutral-200 font-medium">FAGARIGID</span> — Developer • Programmer • Entrepreneur
                </p>
                <p class="mt-6 max-w-2xl text-neutral-300 leading-relaxed">
                    S1 Teknik Informatika student at Universitas Islam Sumatera Barat. Building web applications,
                    backend systems, database integrations, and co-founding <strong class="text-white">PT KORODOI
                        (KD)</strong>
                    with Abdul Aziz.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="https://github.com/FAGARIGID" target="_blank" rel="noopener"
                        class="px-5 py-2.5 bg-white text-neutral-950 text-sm font-semibold hover:bg-neutral-200 transition">
                        GitHub @FAGARIGID
                    </a>
                    <a href="#projects"
                        class="px-5 py-2.5 border border-neutral-700 text-neutral-200 text-sm hover:border-neutral-400 transition">
                        View Projects
                    </a>
                </div>
            </section>

            <!-- About & Education -->
            <section id="about"
                class="max-w-5xl mx-auto px-6 py-16 border-b border-neutral-900 grid md:grid-cols-2 gap-10">
                <div>
                    <h2 class="mono text-xs uppercase tracking-widest text-neutral-400 mb-4">Profile</h2>
                    <dl class="divide-y divide-neutral-900 border-t border-b border-neutral-900 text-sm">
                        <div class="py-3 flex justify-between gap-4">
                            <dt class="text-neutral-500">Full Name</dt>
                            <dd class="text-neutral-200 text-right">Muhammad Faridz Maulana</dd>
                        </div>
                        <div class="py-3 flex justify-between gap-4">
                            <dt class="text-neutral-500">Birth</dt>
                            <dd class="text-neutral-200 text-right">Batam, 27 December 2003</dd>
                        </div>
                        <div class="py-3 flex justify-between gap-4">
                            <dt class="text-neutral-500">University</dt>
                            <dd class="text-neutral-200 text-right">Universitas Islam Sumatera Barat</dd>
                        </div>
                        <div class="py-3 flex justify-between gap-4">
                            <dt class="text-neutral-500">Major</dt>
                            <dd class="text-neutral-200 text-right">S1 Teknik Informatika</dd>
                        </div>
                        <div class="py-3 flex justify-between gap-4">
                            <dt class="text-neutral-500">Typing Speed</dt>
                            <dd class="mono text-neutral-200 text-right">95–105+ WPM</dd>
                        </div>
                    </dl>
                </div>

                <div>
                    <h2 class="mono text-xs uppercase tracking-widest text-neutral-400 mb-4">Education</h2>
                    <ul class="space-y-2.5 text-sm text-neutral-300">
                        <li class="flex justify-between border border-neutral-900 bg-neutral-900/40 px-4 py-2.5">
                            <span class="text-neutral-500">University</span>
                            <span>Universitas Islam Sumatera Barat</span>
                        </li>
                        <li class="flex justify-between border border-neutral-900 bg-neutral-900/40 px-4 py-2.5">
                            <span class="text-neutral-500">Senior High</span>
                            <span>MAN 3 Kota Padang</span>
                        </li>
                        <li class="flex justify-between border border-neutral-900 bg-neutral-900/40 px-4 py-2.5">
                            <span class="text-neutral-500">Junior High</span>
                            <span>SMP Angkasa Lanud Sutan Sjahrir • SMP Al-Azhar</span>
                        </li>
                        <li class="flex justify-between border border-neutral-900 bg-neutral-900/40 px-4 py-2.5">
                            <span class="text-neutral-500">Elementary</span>
                            <span>SD Negeri 005 Lubuk Baja, Batam</span>
                        </li>
                        <li class="flex justify-between border border-neutral-900 bg-neutral-900/40 px-4 py-2.5">
                            <span class="text-neutral-500">Kindergarten</span>
                            <span>TK Hang Tuah, Batam</span>
                        </li>
                    </ul>
                </div>
            </section>

            <!-- Technical Stack -->
            <section id="stack" class="max-w-5xl mx-auto px-6 py-16 border-b border-neutral-900">
                <h2 class="mono text-xs uppercase tracking-widest text-neutral-400 mb-6">Technical Stack</h2>
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="border border-neutral-800 bg-neutral-900/30 p-5">
                        <div class="mono text-xs text-neutral-500 mb-2">LANGUAGES</div>
                        <p class="text-white font-medium">PHP, Python, Lua, Java</p>
                        <p class="mt-2 text-xs text-neutral-400">Backend APIs, automation scripts, and core OOP logic.
                        </p>
                    </div>
                    <div class="border border-neutral-800 bg-neutral-900/30 p-5">
                        <div class="mono text-xs text-neutral-500 mb-2">FRAMEWORKS</div>
                        <p class="text-white font-medium">Laravel, CodeIgniter 3</p>
                        <p class="mt-2 text-xs text-neutral-400">MVC architecture, routing, Blade views, and database
                            integration.</p>
                    </div>
                    <div class="border border-neutral-800 bg-neutral-900/30 p-5">
                        <div class="mono text-xs text-neutral-500 mb-2">CLOUD &amp; DEPLOY</div>
                        <p class="text-white font-medium">Vercel, InfinityFree, GitHub</p>
                        <p class="mt-2 text-xs text-neutral-400">Serverless PHP deployments, Git workflows, and web
                            hosting.</p>
                    </div>
                </div>
            </section>

            <!-- Projects -->
            <section id="projects" class="max-w-5xl mx-auto px-6 py-16 border-b border-neutral-900">
                <h2 class="mono text-xs uppercase tracking-widest text-neutral-400 mb-6">Repositories &amp; Builds</h2>
                <div class="grid md:grid-cols-2 gap-4">
                    <a href="https://github.com/FAGARIGID/QRASANUSANTARA" target="_blank" rel="noopener"
                        class="block border border-neutral-800 bg-neutral-900/30 p-6 hover:border-neutral-500 transition">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-white">QRASANUSANTARA</span>
                            <span class="mono text-xs text-neutral-400">Laravel</span>
                        </div>
                        <p class="mt-2 text-sm text-neutral-400">
                            Web application deployed on Vercel with serverless PHP routing.
                        </p>
                    </a>
                    <a href="https://github.com/FAGARIGID/PORTOFOLIO" target="_blank" rel="noopener"
                        class="block border border-neutral-800 bg-neutral-900/30 p-6 hover:border-neutral-500 transition">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-white">PORTOFOLIO</span>
                            <span class="mono text-xs text-neutral-400">vercel-php@0.7.1</span>
                        </div>
                        <p class="mt-2 text-sm text-neutral-400">
                            Personal developer portfolio &amp; deployment sandbox.
                        </p>
                    </a>
                </div>
            </section>

            <!-- PT KORODOI -->
            <section id="korodoi" class="max-w-5xl mx-auto px-6 py-16">
                <div class="border border-neutral-800 bg-neutral-900/50 p-8">
                    <div class="mono text-xs uppercase tracking-widest text-neutral-400">Business &amp;
                        Entrepreneurship</div>
                    <h2 class="mt-2 text-2xl font-bold text-white">PT KORODOI (KD)</h2>
                    <p class="mt-3 text-neutral-300 leading-relaxed max-w-3xl">
                        Started together with partner <strong class="text-white">Abdul Aziz</strong>. The name KORODOI
                        was introduced by Abdul Aziz and became the foundation for building all-in-one digital
                        solutions.
                    </p>
                    <p class="mt-4 mono text-xs text-neutral-400">
                        LEARNING • CODING • CREATING • EXPLORING — THINK DIFFERENTLY. CODE DIFFERENTLY.
                    </p>
                </div>
            </section>
        </main>

        <footer class="border-t border-neutral-900 py-6 text-center mono text-xs text-neutral-500">
            FAGARIGID.exe — SYSTEM ONLINE • {{ date('Y') }}
        </footer>
    </div>
</body>

</html>
