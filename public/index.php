<!DOCTYPE html>
<html lang="pt-BR" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0b1120">
    <title>PHP + Vite | Tema dark</title>
    <script>
        tailwind = { config: { darkMode: 'class' } };
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script type="module" src="/assets/js/bundle.js"></script>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <main class="relative flex min-h-screen items-center justify-center overflow-hidden px-6 py-16">
        <div aria-hidden="true" class="pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full bg-indigo-600/20 blur-3xl"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-24 -right-24 h-80 w-80 rounded-full bg-cyan-500/10 blur-3xl"></div>

        <section class="relative w-full max-w-3xl rounded-3xl border border-slate-800 bg-slate-900/90 p-8 shadow-2xl shadow-black/40 sm:p-12">
            <header class="mb-12 flex items-center justify-between">
                <a href="#inicio" class="text-lg font-bold tracking-tight text-white">PHP<span class="text-indigo-400">+</span>Vite</a>
                <span class="rounded-full border border-emerald-400/20 bg-emerald-400/10 px-3 py-1 text-xs font-medium text-emerald-300">Pronto para começar</span>
            </header>

            <div id="inicio" class="max-w-xl">
                <p class="mb-4 text-sm font-semibold uppercase tracking-[0.2em] text-indigo-300">Seu próximo projeto</p>
                <h1 class="text-4xl font-bold leading-tight tracking-tight text-white sm:text-5xl">Uma base moderna para suas ideias.</h1>
                <p class="mt-5 text-lg leading-8 text-slate-400">Uma página com tema escuro, construída com Tailwind CSS e pronta para personalizar.</p>

                <div x-data="{ count: 0 }" class="mt-9 flex flex-wrap items-center gap-4">
                    <button @click="count++" class="rounded-xl bg-indigo-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-500/20 transition hover:bg-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-300 focus:ring-offset-2 focus:ring-offset-slate-900">Clique aqui</button>
                    <p class="text-sm text-slate-400">Cliques: <span class="font-semibold text-white" x-text="count">0</span></p>
                </div>
            </div>

            <footer class="mt-14 border-t border-slate-800 pt-6 text-sm text-slate-500">
                Construído com <span class="text-slate-300">PHP</span>, <span class="text-slate-300">Vite</span> e <span class="text-slate-300">Tailwind CSS</span>.
            </footer>
        </section>
    </main>
</body>
</html>
