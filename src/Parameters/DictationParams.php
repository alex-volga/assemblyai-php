<?php

declare(strict_types=1);

namespace AssemblyAI\Parameters;

use AssemblyAI\Enums\RewriteMode;

final class DictationParams
{
    /**
     * @param array<string, mixed>|null $llm
     * @param array<string, mixed> $extra
     */
    public function __construct(
        public RewriteMode|string|null $rewriteMode = null,
        public ?string $llmInstruction = null,
        public ?array $llm = null,
        public array $extra = [],
    ) {
    }

    public static function create(): self
    {
        return new self();
    }

    public function withRewriteMode(RewriteMode|string $mode): self
    {
        $this->rewriteMode = $mode;
        return $this;
    }

    public function withLlmInstruction(string $instruction): self
    {
        $this->llmInstruction = $instruction;
        return $this;
    }

    /**
     * Set an LLM Gateway chat completions request object (with messages/prompt, model, etc.).
     *
     * @param array<string, mixed> $llm
     */
    public function withLlm(array $llm): self
    {
        $this->llm = $llm;
        return $this;
    }

    /**
     * @param array<string, mixed> $extra
     */
    public function withExtra(array $extra): self
    {
        $this->extra = array_merge($this->extra, $extra);
        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [
            'rewrite_mode' => $this->rewriteMode instanceof RewriteMode ? $this->rewriteMode->value : $this->rewriteMode,
            'llm_instruction' => $this->llmInstruction,
            'llm' => $this->llm,
        ];

        $merged = array_merge($data, $this->extra);

        return array_filter($merged, static fn ($v) => $v !== null);
    }
}
