<?php

declare(strict_types=1);

namespace AssemblyAI\ValueObjects;

final readonly class SyncTranscript
{
    /**
     * @param list<Word> $words
     * @param array<string, mixed> $raw
     */
    public function __construct(
        public string $text,
        public array $words = [],
        public ?float $confidence = null,
        public ?int $audioDurationMs = null,
        public ?string $sessionId = null,
        public ?float $requestTimeMs = null,
        public array $raw = [],
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $words = [];
        if (isset($data['words']) && is_array($data['words'])) {
            foreach ($data['words'] as $w) {
                if (is_array($w)) {
                    $words[] = Word::fromArray($w);
                }
            }
        }

        return new self(
            text: (string) ($data['text'] ?? ''),
            words: $words,
            confidence: isset($data['confidence']) ? (float) $data['confidence'] : null,
            audioDurationMs: isset($data['audio_duration_ms']) ? (int) $data['audio_duration_ms'] : null,
            sessionId: isset($data['session_id']) ? (string) $data['session_id'] : null,
            requestTimeMs: isset($data['request_time_ms']) ? (float) $data['request_time_ms'] : null,
            raw: $data,
        );
    }
}
