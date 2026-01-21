<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Job;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $activeJobs = Job::query()
            ->whereNotIn('status', ['DONE', 'FAILED'])
            ->count();

        $pendingDocuments = Document::query()
            ->where('status', 'PENDING')
            ->count();

        $completedDocuments = Document::query()
            ->where('status', 'DONE')
            ->count();

        $stats = [
            ['label' => 'Active Jobs', 'value' => (string) $activeJobs, 'tone' => 'bg-emerald-500/10 text-emerald-700'],
            ['label' => 'Pending Uploads', 'value' => (string) $pendingDocuments, 'tone' => 'bg-amber-500/10 text-amber-700'],
            ['label' => 'Completed', 'value' => (string) $completedDocuments, 'tone' => 'bg-cyan-500/10 text-cyan-700'],
        ];

        $documents = Document::query()
            ->latest()
            ->take(6)
            ->get();

        return view('dashboard', [
            'stats' => $stats,
            'documents' => $documents,
        ]);
    }
}
