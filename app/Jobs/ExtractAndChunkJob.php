<?php

namespace App\Jobs;

use App\Models\Chunk;
use App\Models\Job as DocumentJob;
use App\Services\WorkerClient;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ExtractAndChunkJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $jobId;

    public int $tries = 3;

    public function __construct(int $jobId)
    {
        $this->jobId = $jobId;
    }

    public function handle(WorkerClient $workerClient): void
    {
        $job = DocumentJob::query()->with('document')->find($this->jobId);

        if (! $job || ! $job->document) {
            return;
        }

        $job->document->update([
            'status' => 'EXTRACTING',
            'progress' => max($job->document->progress, 1),
        ]);

        $job->update([
            'status' => 'PROCESSING',
            'progress' => max($job->progress, 1),
        ]);

        $filePath = storage_path('app/' . $job->document->stored_path);
        $extract = $workerClient->extract($filePath);

        $job->document->update([
            'source_lang' => $extract['lang'] ?? null,
            'pages' => $extract['pages'] ?? null,
            'status' => 'CHUNKING',
            'progress' => max($job->document->progress, 5),
        ]);

        $chunkResponse = $workerClient->chunk($extract['text'] ?? '');
        $chunks = $chunkResponse['chunks'] ?? [];

        foreach ($chunks as $chunkPayload) {
            $chunkIndex = $chunkPayload['index'];
            $text = $chunkPayload['text'] ?? '';

            $existing = Chunk::query()
                ->where('document_id', $job->document_id)
                ->where('chunk_index', $chunkIndex)
                ->first();

            if ($existing && $existing->status === 'DONE') {
                continue;
            }

            $tokensEstimate = (int) floor(mb_strlen($text) / 4);

            Chunk::updateOrCreate(
                ['document_id' => $job->document_id, 'chunk_index' => $chunkIndex],
                [
                    'text' => $text,
                    'status' => 'PENDING',
                    'tokens_estimate' => $tokensEstimate,
                ]
            );
        }

        $job->document->update([
            'total_chunks' => count($chunks),
            'status' => 'PROCESSING',
            'progress' => max($job->document->progress, 10),
        ]);

        ProcessChunksJob::dispatch($job->id);
    }
}
