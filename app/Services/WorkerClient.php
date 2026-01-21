<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WorkerClient
{
    public function extract(string $filePath): array
    {
        return $this->request('/extract', ['file_path' => $filePath]);
    }

    public function chunk(string $text, int $chunkSize = 4000): array
    {
        return $this->request('/chunk', ['text' => $text, 'chunk_size' => $chunkSize]);
    }

    public function summarize(string $text, string $level, string $targetLang): array
    {
        return $this->request('/summarize', [
            'text' => $text,
            'level' => $level,
            'target_lang' => $targetLang,
        ]);
    }

    public function translate(string $text, string $targetLang): array
    {
        return $this->request('/translate', [
            'text' => $text,
            'target_lang' => $targetLang,
        ]);
    }

    private function request(string $path, array $payload): array
    {
        $baseUrl = config('services.docpilot_worker.base_url');

        if (! $baseUrl) {
            throw new \RuntimeException('Worker base URL is not configured.');
        }

        $response = Http::timeout(120)->post(rtrim($baseUrl, '/') . $path, $payload);

        return $response->throw()->json();
    }
}
