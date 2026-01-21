from __future__ import annotations

import os
from dataclasses import dataclass

from langdetect import DetectorFactory, detect

DetectorFactory.seed = 0


class BaseProvider:
    def detect_language(self, text: str) -> str:
        raise NotImplementedError

    def summarize(self, text: str, level: str, target_lang: str) -> str:
        raise NotImplementedError

    def translate(self, text: str, target_lang: str) -> str:
        raise NotImplementedError


@dataclass
class OpenAILikeProvider(BaseProvider):
    api_key: str | None
    base_url: str | None

    def detect_language(self, text: str) -> str:
        snippet = text.strip()[:5000]
        if not snippet:
            return "unknown"
        try:
            return detect(snippet)
        except Exception:
            return "unknown"

    def summarize(self, text: str, level: str, target_lang: str) -> str:
        scale = {"short": 800, "medium": 1600, "long": 2600}
        limit = scale.get(level, 1600)
        snippet = text.strip().replace("\n", " ")
        summary = snippet[:limit]
        return f"[summary:{level}:{target_lang}] {summary}".strip()

    def translate(self, text: str, target_lang: str) -> str:
        snippet = text.strip()
        return f"[translate:{target_lang}] {snippet}".strip()


def get_provider() -> BaseProvider:
    provider_name = os.getenv("AI_PROVIDER", "openai_like").lower()
    api_key = os.getenv("AI_API_KEY")
    base_url = os.getenv("AI_API_BASE_URL")

    if provider_name == "openai_like":
        return OpenAILikeProvider(api_key=api_key, base_url=base_url)

    return OpenAILikeProvider(api_key=api_key, base_url=base_url)
