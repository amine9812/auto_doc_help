@extends('layouts.app')

@section('content')
    <div class="space-y-8" x-data="documentProgress(@json(['url' => route('documents.progress', ['id' => $document->id]), 'progress' => $document->progress, 'status' => $document->status]))">
        <section class="flex flex-col gap-4 rounded-3xl border border-white/80 bg-white/80 p-8 shadow-sm">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Document Details</p>
                    <h1 class="text-3xl font-semibold text-slate-900">{{ $document->title }}</h1>
                    <p class="mt-2 text-sm text-slate-600">
                        {{ $document->original_filename }} • Source {{ strtoupper($document->source_lang ?? 'n/a') }}
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="rounded-full border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600" x-text="status">
                        {{ $document->status }}
                    </span>
                    <a href="{{ route('upload.create') }}" class="rounded-full bg-slate-900 px-4 py-2 text-xs font-semibold text-white">
                        New Job
                    </a>
                </div>
            </div>
            <div class="grid gap-4 md:grid-cols-3">
                <div class="rounded-2xl border border-slate-100 bg-white p-4">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Pages</p>
                    <p class="mt-3 text-2xl font-semibold text-slate-900">{{ $document->pages ?? 0 }}</p>
                </div>
                <div class="rounded-2xl border border-slate-100 bg-white p-4">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Chunks</p>
                    <p class="mt-3 text-2xl font-semibold text-slate-900">{{ $document->total_chunks ?? 0 }}</p>
                </div>
                <div class="rounded-2xl border border-slate-100 bg-white p-4">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Progress</p>
                    <p class="mt-3 text-2xl font-semibold text-slate-900" x-text="`${progress}%`">{{ $document->progress }}%</p>
                </div>
            </div>
            <div>
                <div class="flex items-center justify-between text-xs text-slate-500">
                    <span>Processing</span>
                    <span x-text="`${progress}%`">{{ $document->progress }}%</span>
                </div>
                <div class="mt-2 h-2 rounded-full bg-slate-100">
                    <div class="h-2 rounded-full bg-gradient-to-r from-cyan-500 to-emerald-400" x-bind:style="`width: ${progress}%`" style="width: {{ $document->progress }}%"></div>
                </div>
            </div>
        </section>

        <section class="rounded-3xl border border-white/80 bg-white/80 p-8 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-slate-900">Jobs</h2>
                    <p class="text-sm text-slate-500">Track summarization and translation runs.</p>
                </div>
                <button class="rounded-full border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600">View Logs</button>
            </div>
            <div class="mt-6 space-y-4">
                @forelse ($jobs as $job)
                    <div class="rounded-2xl border border-slate-100 bg-white p-5">
                        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                            <div>
                                <p class="text-sm font-semibold text-slate-900">Job #{{ $job->id }} • {{ strtoupper($job->type) }}</p>
                                <p class="text-xs text-slate-500">Target {{ strtoupper($job->target_lang) }} • {{ ucfirst($job->level ?? 'n/a') }} summary</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="rounded-full border border-slate-200 px-3 py-1 text-xs font-semibold text-slate-600">
                                    {{ $job->status }}
                                </span>
                                <a href="{{ route('jobs.show', ['id' => $job->id]) }}" class="rounded-full bg-slate-900 px-4 py-2 text-xs font-semibold text-white">Details</a>
                            </div>
                        </div>
                        <div class="mt-4">
                            <div class="flex items-center justify-between text-xs text-slate-500">
                                <span>Progress</span>
                                <span>{{ $job->progress }}%</span>
                            </div>
                            <div class="mt-2 h-2 rounded-full bg-slate-100">
                                <div class="h-2 rounded-full bg-gradient-to-r from-amber-400 to-cyan-500" style="width: {{ $job->progress }}%"></div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/70 p-6 text-sm text-slate-500">
                        No jobs yet. Upload and create a task to start processing this document.
                    </div>
                @endforelse
            </div>
        </section>

        <section class="rounded-3xl border border-white/80 bg-white/80 p-8 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-slate-900">Result Preview</h2>
                    <p class="text-sm text-slate-500">Chunk summaries and translation output will appear here.</p>
                </div>
                <div class="flex items-center gap-2">
                    @if ($jobs->first())
                        <a href="{{ route('download', ['jobId' => $jobs->first()->id, 'format' => 'html']) }}" class="rounded-full border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600">Download HTML</a>
                        <a href="{{ route('download', ['jobId' => $jobs->first()->id, 'format' => 'pdf']) }}" class="rounded-full border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600">Download PDF</a>
                    @else
                        <button class="rounded-full border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-400" disabled>Download HTML</button>
                        <button class="rounded-full border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-400" disabled>Download PDF</button>
                    @endif
                </div>
            </div>
            <div class="mt-6 rounded-2xl border border-dashed border-slate-200 bg-slate-50/60 p-6 text-sm text-slate-500">
                Results will populate once processing finishes. Preview will show executive summary and key translated sections.
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('documentProgress', (payload) => ({
                progress: payload.progress,
                status: payload.status,
                init() {
                    this.poll();
                    this.timer = setInterval(() => this.poll(), 2000);
                },
                async poll() {
                    const response = await fetch(payload.url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                    if (!response.ok) return;
                    const data = await response.json();
                    this.progress = data.progress;
                    this.status = data.status;
                },
            }));
        });
    </script>
@endsection
