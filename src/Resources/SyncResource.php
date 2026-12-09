<?php

declare(strict_types=1);

namespace AssemblyAI\Resources;

use AssemblyAI\Enums\SpeechModel;
use AssemblyAI\ValueObjects\SyncTranscript;
use Psr\Http\Message\StreamInterface;

/**
 * Sync Speech-to-Text API resource (single-request transcription without polling).
 */
final class SyncResource extends AbstractResource
{
    /**
     * Transcribe a finished recording up to 20 minutes / 256 MB in a single request.
     *
     * @param string|resource|StreamInterface $audio
     * @param array<string, mixed>|null $config
     */
    public function transcribe(
        mixed $audio,
        ?array $config = null,
        SpeechModel|string|null $model = null,
        ?string $filename = null,
    ): SyncTranscript {
        return $this->sendAudio('/v1/transcribe', $audio, $config, $model, $filename);
    }

    /**
     * Transcribe short live audio up to 120 seconds in a single request.
     *
     * @param string|resource|StreamInterface $audio
     * @param array<string, mixed>|null $config
     */
    public function transcribeLive(
        mixed $audio,
        ?array $config = null,
        SpeechModel|string|null $model = null,
        ?string $filename = null,
    ): SyncTranscript {
        return $this->sendAudio('/v1/transcribe/live', $audio, $config, $model, $filename);
    }

    /**
     * Pre-warm the HTTP connection to the Sync API endpoint.
     */
    public function warm(): void
    {
        $url = rtrim($this->config->syncBaseUrl, '/') . '/v1/warm';
        $this->http->get($url);
    }

    /**
     * @param string|resource|StreamInterface $audio
     * @param array<string, mixed>|null $config
     */
    private function sendAudio(
        string $endpoint,
        mixed $audio,
        ?array $config,
        SpeechModel|string|null $model,
        ?string $filename,
    ): SyncTranscript {
        $url = rtrim($this->config->syncBaseUrl, '/') . $endpoint;
        $headers = [];
        if ($model !== null) {
            $headers['X-AAI-Model'] = $model instanceof SpeechModel ? $model->value : $model;
        }

        $response = $this->http->postMultipart(
            path: $url,
            audio: $audio,
            config: $config,
            headers: $headers,
            filename: $filename,
        );

        return SyncTranscript::fromArray($response->json());
    }
}
