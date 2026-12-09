<?php

declare(strict_types=1);

namespace AssemblyAI\Exceptions;

use Throwable;

class RateLimitException extends ClientException
{
    /**
     * @param array<string, mixed>|null $responseBody
     */
    public function __construct(
        string $message,
        int $code = 0,
        ?int $statusCode = null,
        ?array $responseBody = null,
        ?Throwable $previous = null,
        private readonly ?int $retryAfter = null,
    ) {
        parent::__construct($message, $code, $statusCode, $responseBody, $previous);
    }

    public function getRetryAfter(): ?int
    {
        return $this->retryAfter;
    }
}
