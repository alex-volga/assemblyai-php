<?php

declare(strict_types=1);

namespace AssemblyAI\Resources;

use AssemblyAI\Parameters\DictationParams;
use AssemblyAI\ValueObjects\DictationResponse;
use Psr\Http\Message\StreamInterface;

/**
 * Dictation API resource (single-request transcription + LLM cleanup/rewrite).
 */
final class DictationResource extends AbstractResource
{
    /**
     * Transcribe and clean up a finished recording up to 20 minutes.
     *
     * @param string|resource|StreamInterface $audio
     * @param DictationParams|array<string, mixed>|null $params
     */
    public function transcribe(
        mixed $audio,
        DictationParams|array|null $params = null,
        ?string $filename = null,
    ): DictationResponse {
        return $this->sendAudio('/v1/transcribe', $audio, $params, $filename);
    }

    /**
     * Transcribe and clean up live spoken audio up to 120 seconds (WAV or raw PCM).
     *
     * @param string|resource|StreamInterface $audio
     * @param DictationParams|array<string, mixed>|null $params
     */
    public function transcribeLive(
        mixed $audio,
        DictationParams|array|null $params = null,
        ?string $filename = null,
    ): DictationResponse {
        return $this->sendAudio('/v1/transcribe/live', $audio, $params, $filename);
    }

    /**
     * @param string|resource|StreamInterface $audio
     * @param DictationParams|array<string, mixed>|null $params
     */
    private function sendAudio(
        string $endpoint,
        mixed $audio,
        DictationParams|array|null $params,
        ?string $filename,
    ): DictationResponse {
        $url = rtrim($this->config->dictationBaseUrl, '/') . $endpoint;
        $config = $params instanceof DictationParams ? $params->toArray() : $params;

        $response = $this->http->postMultipart(
            path: $url,
            audio: $audio,
            config: $config,
            filename: $filename,
        );

        return DictationResponse::fromArray($response->json());
    }
}
