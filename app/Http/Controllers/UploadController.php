<?php

namespace App\Http\Controllers;

use App\Services\DocumentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UploadController extends Controller
{
    public function create(): View
    {
        return view('upload');
    }

    public function store(Request $request, DocumentService $documentService): RedirectResponse
    {
        $validated = $request->validate([
            'document' => ['required', 'file', 'mimes:pdf,docx,txt', 'max:512000'],
            'type' => ['required', 'in:summarize,translate,both'],
            'target_lang' => ['required', 'in:en,fr'],
            'level' => ['nullable', 'in:short,medium,long'],
            'title' => ['nullable', 'string', 'max:255'],
        ]);

        $job = $documentService->createFromUpload($validated['document'], $validated);

        return redirect()->route('documents.show', ['id' => $job->document_id]);
    }
}
