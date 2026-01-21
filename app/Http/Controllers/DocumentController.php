<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class DocumentController extends Controller
{
    public function show(int $id): View
    {
        $document = Document::query()
            ->with('jobs')
            ->findOrFail($id);

        return view('documents.show', [
            'document' => $document,
            'jobs' => $document->jobs,
        ]);
    }

    public function progress(int $id): JsonResponse
    {
        $document = Document::query()->select('id', 'status', 'progress')->findOrFail($id);

        return response()->json([
            'status' => $document->status,
            'progress' => $document->progress,
        ]);
    }
}
