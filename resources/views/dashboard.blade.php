@extends('layouts.app')

@section('content')
    <div class="flex flex-col gap-8">
        <section class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Dashboard</p>
                <h1 class="text-3xl font-semibold text-slate-900">Document Operations Hub</h1>
                <p class="mt-2 max-w-2xl text-sm text-slate-600">
                    Track long-form extraction, chunking, and AI processing in one place. Queue-ready, built for book-length files.
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('upload.create') }}" class="rounded-full bg-slate-900 px-5 py-2 text-sm font-medium text-white shadow-lg shadow-slate-900/25">
                    New Upload
                </a>
                <button class="rounded-full border border-slate-200 px-5 py-2 text-sm font-medium text-slate-700 shadow-sm">
                    View Queue
                </button>
            </div>
        </section>

        <section class="grid gap-4 md:grid-cols-3">
            @foreach ($stats as $stat)
                <div class="rounded-3xl border border-white/80 bg-white/80 p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-slate-500">{{ $stat['label'] }}</p>
                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $stat['tone'] }}">Live</span>
                    </div>
                    <p class="mt-6 text-3xl font-semibold text-slate-900">{{ $stat['value'] }}</p>
                </div>
            @endforeach
        </section>

        <section class="rounded-3xl border border-white/80 bg-white/80 p-6 shadow-sm">
            <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-slate-900">Recent Documents</h2>
                    <p class="text-sm text-slate-500">Cards update in real time as jobs move through the pipeline.</p>
                </div>
                <div class="flex items-center gap-2">
                    <button class="rounded-full border border-slate-200 px-4 py-2 text-xs font-medium text-slate-600">Filter</button>
                    <button class="rounded-full border border-slate-200 px-4 py-2 text-xs font-medium text-slate-600">Sort</button>
                </div>
            </div>

            <div class="mt-6 grid gap-4">
                @forelse ($documents as $document)
                    <div class="rounded-2xl border border-slate-100 bg-gradient-to-br from-white to-slate-50 p-5 shadow-sm">
                        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                            <div>
                                <p class="text-lg font-semibold text-slate-900">{{ $document->title }}</p>
                                <p class="text-xs text-slate-500">{{ $document->original_filename }} • Updated {{ $document->updated_at?->diffForHumans() }}</p>
                            </div>
                            <div class="flex items-center gap-4">
                                <span class="rounded-full border border-slate-200 px-3 py-1 text-xs font-semibold text-slate-600">
                                    {{ $document->status }}
                                </span>
                                <a href="{{ route('documents.show', ['id' => $document->id]) }}" class="rounded-full bg-slate-900 px-4 py-2 text-xs font-semibold text-white">
                                    View
                                </a>
                            </div>
                        </div>
                        <div class="mt-4">
                            <div class="flex items-center justify-between text-xs text-slate-500">
                                <span>Progress</span>
                                <span>{{ $document->progress }}%</span>
                            </div>
                            <div class="mt-2 h-2 rounded-full bg-slate-100">
                                <div class="h-2 rounded-full bg-gradient-to-r from-cyan-500 to-emerald-400" style="width: {{ $document->progress }}%"></div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/70 p-6 text-sm text-slate-500">
                        No documents yet. Upload a PDF, DOCX, or TXT file to start processing.
                    </div>
                @endforelse
            </div>
        </section>
    </div>
@endsection
