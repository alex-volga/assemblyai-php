<?php

declare(strict_types=1);

namespace AssemblyAI\ValueObjects;

final readonly class DictationResponse
{
    /**
     * @param list<Word> $words
     * @param array<string, mixed> $raw
     */
    public function __construct(
        public string $text,
        public ?string $llmResponse = null,
        public ?string $llmError = null,
        public array $words = [],
        public ?float $confidence = null,
        public ?int $audioDurationMs = null,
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
            llmResponse: isset($data['llm_response']) ? (string) $data['llm_response'] : null,
            llmError: isset($data['llm_error']) ? (string) $data['llm_error'] : null,
            words: $words,
            confidence: isset($data['confidence']) ? (float) $data['confidence'] : null,
            audioDurationMs: isset($data['audio_duration_ms']) ? (int) $data['audio_duration_ms'] : null,
            raw: $data,
        );
    }
}
