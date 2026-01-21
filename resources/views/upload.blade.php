@extends('layouts.app')

@section('content')
    <div class="grid gap-8 lg:grid-cols-[1.2fr_0.8fr]">
        <section class="rounded-3xl border border-white/80 bg-white/80 p-8 shadow-sm">
            <div>
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">New Upload</p>
                <h1 class="text-3xl font-semibold text-slate-900">Prepare your document pipeline</h1>
                <p class="mt-2 text-sm text-slate-600">
                    Upload book-scale PDFs, DOCX, or TXT files and launch summarization or translation jobs.
                </p>
            </div>

            <form class="mt-8 space-y-6" action="{{ route('upload.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/70 p-6">
                    <label class="flex cursor-pointer flex-col items-center justify-center gap-3 text-center">
                        <span class="text-sm font-semibold text-slate-700">Drop files here or click to browse</span>
                        <span class="text-xs text-slate-500">PDF, DOCX, TXT up to 400 pages</span>
                        <input name="document" type="file" class="hidden" required />
                    </label>
                </div>

                <div class="grid gap-4 md:grid-cols-3">
                    <div class="rounded-2xl border border-slate-200 bg-white p-4">
                        <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Mode</p>
                        <select name="type" class="mt-3 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                            <option value="summarize">Summarize</option>
                            <option value="translate">Translate</option>
                            <option value="both">Both</option>
                        </select>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-4">
                        <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Output Language</p>
                        <select name="target_lang" class="mt-3 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                            <option value="en">English (en)</option>
                            <option value="fr">French (fr)</option>
                        </select>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-4">
                        <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Summary Length</p>
                        <select name="level" class="mt-3 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                            <option value="short">Short</option>
                            <option value="medium" selected>Medium</option>
                            <option value="long">Long</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="w-full rounded-2xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-slate-900/20">
                    Launch Job
                </button>
            </form>
        </section>

        <aside class="space-y-6">
            <div class="rounded-3xl border border-white/80 bg-white/80 p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900">Queue readiness</h2>
                <p class="mt-2 text-sm text-slate-600">
                    Jobs are enqueued and processed by the FastAPI worker. You can keep working while processing continues.
                </p>
                <div class="mt-6 space-y-4 text-sm text-slate-600">
                    <div class="flex items-start gap-3">
                        <span class="mt-1 inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
                        <p>Automatic language detection for any source file.</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="mt-1 inline-flex h-2 w-2 rounded-full bg-cyan-400"></span>
                        <p>Chunk-level retries keep long documents resilient.</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="mt-1 inline-flex h-2 w-2 rounded-full bg-amber-400"></span>
                        <p>Exports available in HTML and PDF once complete.</p>
                    </div>
                </div>
            </div>

            <div class="rounded-3xl border border-white/80 bg-gradient-to-br from-slate-900 to-slate-800 p-6 text-white shadow-lg shadow-slate-900/30">
                <h3 class="text-lg font-semibold">Need a refresher?</h3>
                <p class="mt-2 text-sm text-slate-200">
                    Review how we summarize books, translate in parallel, and merge chapters into a single report.
                </p>
                <button class="mt-6 rounded-full border border-white/30 px-4 py-2 text-xs font-semibold">Open Guide</button>
            </div>
        </aside>
    </div>
@endsection
