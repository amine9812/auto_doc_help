<?php

namespace App\Services;

use App\Models\Job;
use App\Models\Result;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class ExportService
{
    public function export(Job $job, string $format): string
    {
        $result = Result::query()->where('job_id', $job->id)->firstOrFail();
        $document = $job->document;

        if ($format === 'html') {
            $path = $result->html_path ?? $this->buildPath($job->id, 'html');
            $html = view('exports.result', [
                'document' => $document,
                'job' => $job,
                'result' => $result,
            ])->render();

            Storage::disk('local')->put($path, $html);
            $result->update(['html_path' => $path]);

            return $path;
        }

        if ($format === 'pdf') {
            $path = $result->pdf_path ?? $this->buildPath($job->id, 'pdf');
            $pdf = Pdf::loadView('exports.result', [
                'document' => $document,
                'job' => $job,
                'result' => $result,
            ]);

            Storage::disk('local')->put($path, $pdf->output());
            $result->update(['pdf_path' => $path]);

            return $path;
        }

        throw new \InvalidArgumentException('Unsupported export format.');
    }

    private function buildPath(int $jobId, string $extension): string
    {
        return "exports/job_{$jobId}.{$extension}";
    }
}
