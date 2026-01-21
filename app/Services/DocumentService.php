<?php

namespace App\Services;

use App\Jobs\ExtractAndChunkJob;
use App\Models\Document;
use App\Models\Job;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class DocumentService
{
    public function createFromUpload(UploadedFile $file, array $payload): Job
    {
        return DB::transaction(function () use ($file, $payload) {
            $storedPath = $file->store('uploads');
            $originalName = $file->getClientOriginalName();
            $title = $payload['title'] ?? null;
            $title = $title ?: pathinfo($originalName, PATHINFO_FILENAME);

            $document = Document::create([
                'title' => $title,
                'original_filename' => $originalName,
                'stored_path' => $storedPath,
                'status' => 'EXTRACTING',
                'progress' => 0,
            ]);

            $job = Job::create([
                'document_id' => $document->id,
                'type' => $payload['type'],
                'target_lang' => $payload['target_lang'],
                'level' => $payload['level'],
                'status' => 'PROCESSING',
                'progress' => 0,
                'started_at' => now(),
            ]);

            ExtractAndChunkJob::dispatch($job->id);

            return $job;
        });
    }
}
