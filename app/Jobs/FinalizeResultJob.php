<?php

namespace App\Jobs;

use App\Models\Chunk;
use App\Models\Job as DocumentJob;
use App\Models\Result;
use App\Services\WorkerClient;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class FinalizeResultJob implements ShouldQueue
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

        $chunks = Chunk::query()
            ->where('document_id', $job->document_id)
            ->orderBy('chunk_index')
            ->get();

        $summaryText = null;
        $translatedText = null;

        if ($job->type === 'summarize') {
            $summaryText = $chunks->pluck('summary_text')->filter()->implode("\n\n");
        } elseif ($job->type === 'translate') {
            $translatedText = $chunks->pluck('translated_text')->filter()->implode("\n\n");
        } else {
            $summaryText = $chunks->pluck('summary_text')->filter()->implode("\n\n");
            if ($summaryText) {
                $translation = $workerClient->translate($summaryText, $job->target_lang);
                $translatedText = $translation['translation'] ?? '';
            }
        }

        Result::updateOrCreate([
            'document_id' => $job->document_id,
            'job_id' => $job->id,
        ], [
            'summary_text' => $summaryText,
            'translated_text' => $translatedText,
        ]);

        $job->update([
            'status' => 'DONE',
            'progress' => 100,
            'finished_at' => now(),
        ]);

        $job->document->update([
            'status' => 'DONE',
            'progress' => 100,
        ]);
    }
}
