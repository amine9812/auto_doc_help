<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Services\ExportService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class DownloadController extends Controller
{
    public function __invoke(Request $request, int $jobId, ExportService $exportService): Response
    {
        $format = $request->query('format', 'pdf');
        if (! in_array($format, ['pdf', 'html'], true)) {
            abort(400, 'Unsupported export format.');
        }

        $job = Job::query()->with('document')->findOrFail($jobId);
        $path = $exportService->export($job, $format);

        if (! Storage::disk('local')->exists($path)) {
            abort(404, 'Export not found.');
        }

        return Storage::disk('local')->download($path);
    }
}
