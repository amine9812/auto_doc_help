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

class ProcessChunksJob implements ShouldQueue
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

        $maxAttempts = 3;
        $totalChunks = $job->document->total_chunks
            ?? Chunk::where('document_id', $job->document_id)->count();

        $chunks = Chunk::query()
            ->where('document_id', $job->document_id)
            ->where(function ($query) use ($maxAttempts) {
                $query->where('status', 'PENDING')
                    ->orWhere(function ($query) use ($maxAttempts) {
                        $query->where('status', 'FAILED')
                            ->where('attempts', '<', $maxAttempts);
                    });
            })
            ->orderBy('chunk_index')
            ->get();

        foreach ($chunks as $chunk) {
            try {
                if ($job->type === 'summarize') {
                    $response = $workerClient->summarize(
                        $chunk->text,
                        $job->level ?? 'medium',
                        $job->target_lang
                    );
                    $chunk->summary_text = $response['summary'] ?? '';
                } elseif ($job->type === 'translate') {
                    $response = $workerClient->translate($chunk->text, $job->target_lang);
                    $chunk->translated_text = $response['translation'] ?? '';
                } else {
                    $summaryResponse = $workerClient->summarize(
                        $chunk->text,
                        $job->level ?? 'medium',
                        $job->document->source_lang ?? $job->target_lang
                    );
                    $chunk->summary_text = $summaryResponse['summary'] ?? '';

                    $translationResponse = $workerClient->translate($chunk->summary_text, $job->target_lang);
                    $chunk->translated_text = $translationResponse['translation'] ?? '';
                }

                $chunk->status = 'DONE';
                $chunk->save();
            } catch (\Throwable $exception) {
                $chunk->attempts = $chunk->attempts + 1;
                if ($chunk->attempts >= $maxAttempts) {
                    $chunk->status = 'FAILED';
                }
                $chunk->save();
                continue;
            }

            $doneCount = Chunk::query()
                ->where('document_id', $job->document_id)
                ->where('status', 'DONE')
                ->count();

            $progress = $totalChunks > 0
                ? (int) round(($doneCount / $totalChunks) * 100)
                : 0;

            $job->update(['progress' => $progress]);
            $job->document->update(['progress' => $progress]);
        }

        $remaining = Chunk::query()
            ->where('document_id', $job->document_id)
            ->where('status', 'PENDING')
            ->count();

        $failed = Chunk::query()
            ->where('document_id', $job->document_id)
            ->where('status', 'FAILED')
            ->count();

        if ($remaining === 0 && $failed === 0) {
            FinalizeResultJob::dispatch($job->id);
            return;
        }

        if ($remaining === 0 && $failed > 0) {
            $job->update(['status' => 'FAILED']);
            $job->document->update(['status' => 'FAILED']);
        }
    }
}
