# DocPilot Pro - Technical Notes

## Chunking Strategy
- Default chunk size is 4,000 characters in the FastAPI worker (`/chunk`).
- Chunking splits by paragraph boundaries first, then hard-splits oversized paragraphs to keep payloads bounded.
- Token estimate is stored in `chunks.tokens_estimate` as `floor(chars / 4)` for quick progress heuristics.

## Merge Strategy
- Summarize: chunk summaries are concatenated into a single final summary in `FinalizeResultJob`.
- Translate: chunk translations are concatenated in order into one final translation.
- Both: chunk summaries are generated first, concatenated, then translated once to the target language.

## Cache Strategy
- Chunk deduplication uses `(document_id, chunk_index)` and skips re-processing `DONE` chunks.
- If the same chunk exists and is already `DONE`, the pipeline treats it as cached and skips rework.
- Future extension: add `hash` column to `chunks` and re-use summaries/translations across documents.

## Limits and Protection
- Upload validation caps at 500 MB (`max:512000` KB) to handle 300-400 page books.
- Worker requests timeout at 120 seconds per call and process one chunk at a time.
- Failed chunk retries are capped at 3 attempts via `chunks.attempts` and job `tries`.
- Queue processing is async via Redis (`QUEUE_CONNECTION=redis`).
