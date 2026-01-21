<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class JobController extends Controller
{
    public function show(int $id): View
    {
        $job = Job::query()
            ->with('document')
            ->findOrFail($id);

        return view('jobs.show', [
            'job' => $job,
        ]);
    }

    public function progress(int $id): JsonResponse
    {
        $job = Job::query()->select('id', 'status', 'progress')->findOrFail($id);

        return response()->json([
            'status' => $job->status,
            'progress' => $job->progress,
        ]);
    }
}
