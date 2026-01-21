from __future__ import annotations

from pathlib import Path
from typing import List

import fitz
from docx import Document
from fastapi import FastAPI, HTTPException
from langdetect import DetectorFactory
from pydantic import BaseModel, Field

from worker.ai_provider import get_provider

DetectorFactory.seed = 0
provider = get_provider()

app = FastAPI(title="DocPilot Worker", version="0.1.0")


class ExtractRequest(BaseModel):
    file_path: str = Field(..., description="Absolute path to the uploaded file")


class ExtractResponse(BaseModel):
    lang: str
    pages: int
    text: str


class ChunkRequest(BaseModel):
    text: str
    chunk_size: int = Field(4000, ge=500, le=20000)


class Chunk(BaseModel):
    index: int
    text: str


class ChunkResponse(BaseModel):
    chunks: List[Chunk]

class SummarizeRequest(BaseModel):
    text: str
    level: str = Field("medium", pattern="^(short|medium|long)$")
    target_lang: str = Field("en")


class SummarizeResponse(BaseModel):
    summary: str


class TranslateRequest(BaseModel):
    text: str
    target_lang: str = Field("en", pattern="^(en|fr)$")


class TranslateResponse(BaseModel):
    translation: str


def extract_pdf(path: Path) -> tuple[int, str]:
    doc = fitz.open(path)
    pages = doc.page_count
    text_parts = []
    for page in doc:
        text_parts.append(page.get_text("text"))
    doc.close()
    return pages, "\n".join(text_parts)


def extract_docx(path: Path) -> tuple[int, str]:
    doc = Document(path)
    paragraphs = [p.text for p in doc.paragraphs if p.text.strip()]
    text = "\n\n".join(paragraphs)
    return len(doc.paragraphs), text


def extract_txt(path: Path) -> tuple[int, str]:
    text = path.read_text(encoding="utf-8", errors="ignore")
    pages = max(1, len(text) // 2000)
    return pages, text


def chunk_text(text: str, chunk_size: int) -> List[Chunk]:
    paragraphs = [p.strip() for p in text.split("\n\n") if p.strip()]
    chunks: List[Chunk] = []
    buffer: List[str] = []
    length = 0

    def flush() -> None:
        nonlocal buffer, length
        if buffer:
            chunks.append(Chunk(index=len(chunks), text="\n\n".join(buffer)))
            buffer = []
            length = 0

    for paragraph in paragraphs:
        if len(paragraph) > chunk_size:
            flush()
            for i in range(0, len(paragraph), chunk_size):
                chunks.append(Chunk(index=len(chunks), text=paragraph[i : i + chunk_size]))
            continue

        if length + len(paragraph) + 2 > chunk_size:
            flush()
        buffer.append(paragraph)
        length += len(paragraph) + 2

    flush()

    if not chunks and text.strip():
        chunks.append(Chunk(index=0, text=text.strip()))

    return chunks


@app.post("/extract", response_model=ExtractResponse)
async def extract(request: ExtractRequest) -> ExtractResponse:
    path = Path(request.file_path)
    if not path.exists():
        raise HTTPException(status_code=404, detail="File not found")

    suffix = path.suffix.lower()
    if suffix == ".pdf":
        pages, text = extract_pdf(path)
    elif suffix == ".docx":
        pages, text = extract_docx(path)
    elif suffix == ".txt":
        pages, text = extract_txt(path)
    else:
        raise HTTPException(status_code=400, detail="Unsupported file type")

    lang = provider.detect_language(text)
    return ExtractResponse(lang=lang, pages=pages, text=text)


@app.post("/chunk", response_model=ChunkResponse)
async def chunk(request: ChunkRequest) -> ChunkResponse:
    chunks = chunk_text(request.text, request.chunk_size)
    return ChunkResponse(chunks=chunks)


@app.post("/summarize", response_model=SummarizeResponse)
async def summarize(request: SummarizeRequest) -> SummarizeResponse:
    summary = provider.summarize(request.text, request.level, request.target_lang)
    return SummarizeResponse(summary=summary)


@app.post("/translate", response_model=TranslateResponse)
async def translate(request: TranslateRequest) -> TranslateResponse:
    translation = provider.translate(request.text, request.target_lang)
    return TranslateResponse(translation=translation)
