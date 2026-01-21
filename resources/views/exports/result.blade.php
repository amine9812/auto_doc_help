<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $document->title }} - Export</title>
    <style>
        body { font-family: 'Helvetica Neue', Arial, sans-serif; color: #1f2937; margin: 40px; }
        h1, h2 { margin-bottom: 12px; }
        .meta { font-size: 12px; color: #6b7280; margin-bottom: 24px; }
        .section { margin-bottom: 32px; }
        .block { background: #f8fafc; border-radius: 12px; padding: 16px; white-space: pre-wrap; }
    </style>
</head>
<body>
    <h1>{{ $document->title }}</h1>
    <div class="meta">
        Source file: {{ $document->original_filename }} · Job #{{ $job->id }} · {{ strtoupper($job->type) }}
    </div>

    @if ($result->summary_text)
        <div class="section">
            <h2>Summary</h2>
            <div class="block">{{ $result->summary_text }}</div>
        </div>
    @endif

    @if ($result->translated_text)
        <div class="section">
            <h2>Translation</h2>
            <div class="block">{{ $result->translated_text }}</div>
        </div>
    @endif
</body>
</html>
