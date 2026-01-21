<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DocPilot Pro</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
    <div class="min-h-screen">
        <header class="border-b border-white/60 bg-white/70 backdrop-blur">
            <div class="mx-auto flex w-full max-w-6xl items-center justify-between px-6 py-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-cyan-500 to-emerald-400 text-white shadow-lg shadow-cyan-500/30">
                        <span class="text-lg font-semibold">DP</span>
                    </div>
                    <div>
                        <p class="text-lg font-semibold text-slate-900">DocPilot Pro</p>
                        <p class="text-sm text-slate-500">Long-form summary + translation automation</p>
                    </div>
                </div>
                <nav class="flex items-center gap-3 text-sm text-slate-600">
                    <a href="{{ route('dashboard') }}" class="rounded-full px-3 py-2 transition hover:bg-slate-100">Dashboard</a>
                    <a href="{{ route('upload.create') }}" class="rounded-full px-3 py-2 transition hover:bg-slate-100">Upload</a>
                    <button class="rounded-full border border-slate-200 px-4 py-2 text-slate-700 shadow-sm transition hover:bg-slate-50">
                        Workspace
                    </button>
                </nav>
            </div>
        </header>

        <main class="mx-auto w-full max-w-6xl px-6 py-10">
            @yield('content')
        </main>

        <footer class="border-t border-white/60 bg-white/60">
            <div class="mx-auto flex w-full max-w-6xl items-center justify-between px-6 py-6 text-xs text-slate-500">
                <p>DocPilot Pro • Designed for book-scale documents</p>
                <p>Queue-ready • MVC-first • AI provider flexible</p>
            </div>
        </footer>
    </div>
</body>
</html>
