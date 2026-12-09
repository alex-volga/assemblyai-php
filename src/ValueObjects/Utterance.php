<?php

declare(strict_types=1);

namespace AssemblyAI\ValueObjects;

final readonly class Utterance
{
    /**
     * @param list<Word> $words
     * @param array<string, string>|null $translatedTexts
     */
    public function __construct(
        public string $speaker,
        public string $text,
        public int $start,
        public int $end,
        public float $confidence,
        public array $words = [],
        public ?float $speakerConfidence = null,
        public ?int $channel = null,
        public ?array $translatedTexts = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $words = [];
        if (isset($data['words']) && is_array($data['words'])) {
            foreach ($data['words'] as $wordData) {
                if (is_array($wordData)) {
                    $words[] = Word::fromArray($wordData);
                }
            }
        }

        /** @var array<string, string>|null $translatedTexts */
        $translatedTexts = null;
        if (isset($data['translated_texts']) && is_array($data['translated_texts'])) {
            $translatedTexts = [];
            foreach ($data['translated_texts'] as $lang => $translatedText) {
                $translatedTexts[(string) $lang] = (string) $translatedText;
            }
        }

        return new self(
            speaker: (string) ($data['speaker'] ?? ''),
            text: (string) ($data['text'] ?? ''),
            start: (int) ($data['start'] ?? 0),
            end: (int) ($data['end'] ?? 0),
            confidence: (float) ($data['confidence'] ?? 0.0),
            words: $words,
            speakerConfidence: isset($data['speaker_confidence']) ? (float) $data['speaker_confidence'] : null,
            channel: isset($data['channel']) ? (int) $data['channel'] : null,
            translatedTexts: $translatedTexts,
        );
    }
}
