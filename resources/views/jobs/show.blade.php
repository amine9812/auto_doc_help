@extends('layouts.app')

@section('content')
    <div class="space-y-8" x-data="jobProgress(@json(['url' => route('jobs.progress', ['id' => $job->id]), 'progress' => $job->progress, 'status' => $job->status]))">
        <section class="rounded-3xl border border-white/80 bg-white/80 p-8 shadow-sm">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Job Details</p>
                    <h1 class="text-3xl font-semibold text-slate-900">Job #{{ $job->id }}</h1>
                    <p class="mt-2 text-sm text-slate-600">
                        {{ strtoupper($job->type) }} • Target {{ strtoupper($job->target_lang) }} • {{ ucfirst($job->level ?? 'n/a') }} summary
                    </p>
                </div>
                <span class="rounded-full border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600" x-text="status">
                    {{ $job->status }}
                </span>
            </div>
            <div class="mt-6">
                <div class="flex items-center justify-between text-xs text-slate-500">
                    <span>Progress</span>
                    <span x-text="`${progress}%`">{{ $job->progress }}%</span>
                </div>
                <div class="mt-2 h-2 rounded-full bg-slate-100">
                    <div class="h-2 rounded-full bg-gradient-to-r from-cyan-500 to-emerald-400" x-bind:style="`width: ${progress}%`" style="width: {{ $job->progress }}%"></div>
                </div>
            </div>
        </section>

        <section class="rounded-3xl border border-white/80 bg-white/80 p-8 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-slate-900">Execution Timeline</h2>
                    <p class="text-sm text-slate-500">Live updates will stream here once queue workers are online.</p>
                </div>
                <button class="rounded-full border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600">Retry Failed</button>
            </div>
            <div class="mt-6 space-y-3 text-sm text-slate-600">
                <div class="flex items-center justify-between rounded-2xl border border-slate-100 bg-white px-4 py-3">
                    <span>Started</span>
                    <span>{{ $job->started_at?->format('Y-m-d H:i') ?? 'n/a' }}</span>
                </div>
                <div class="flex items-center justify-between rounded-2xl border border-slate-100 bg-white px-4 py-3">
                    <span>Chunk processing</span>
                    <span>68% complete</span>
                </div>
                <div class="flex items-center justify-between rounded-2xl border border-slate-100 bg-white px-4 py-3">
                    <span>Next step</span>
                    <span>Translation aggregation</span>
                </div>
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('jobProgress', (payload) => ({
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
