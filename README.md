# DocPilot Pro

DocPilot Pro is a long-form document summarization + translation dashboard built with Laravel 11 (MVC), Redis queues, and a FastAPI worker.

## Features
- Upload PDF/DOCX/TXT files (book-scale friendly)
- Async queue pipeline with progress tracking
- Summarize, translate, or both (summarize then translate)
- Export results to HTML and PDF

## Local Setup

```bash
npm install
php artisan migrate
php artisan serve
```

In a second terminal, run the queue worker and FastAPI service:

```bash
php artisan queue:work redis
cd worker
pip install -r requirements.txt
uvicorn worker.main:app --host 0.0.0.0 --port 8001 --reload
```

Set environment variables as needed:

```
WORKER_BASE_URL=http://localhost:8001
QUEUE_CONNECTION=redis
AI_PROVIDER=openai_like
AI_API_KEY=
AI_API_BASE_URL=
```

## Docker (One Command)

```bash
docker-compose up --build
```

Then visit `http://localhost:8000` and run migrations inside the container:

```bash
docker-compose exec app php artisan migrate --force
```

## Notes
- The worker uses a provider adapter stub in `worker/ai_provider.py`. Replace it with a real LLM API as needed.
- Queue processing expects Redis in `QUEUE_CONNECTION=redis`.
