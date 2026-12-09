<?php

declare(strict_types=1);

namespace AssemblyAI\Tests\Feature;

use AssemblyAI\AssemblyAIClient;
use AssemblyAI\Config;
use AssemblyAI\Enums\SpeechModel;
use AssemblyAI\Tests\MockHttpClient;
use PHPUnit\Framework\TestCase;

final class SyncResourceTest extends TestCase
{
    public function testSyncTranscribe(): void
    {
        $mock = new MockHttpClient();
        $mock->addJsonResponse(200, [
            'text' => 'Hello from sync API.',
            'words' => [
                ['text' => 'Hello', 'start' => 100, 'end' => 300, 'confidence' => 0.99],
                ['text' => 'from', 'start' => 320, 'end' => 450, 'confidence' => 0.98],
            ],
            'confidence' => 0.985,
            'audio_duration_ms' => 1200,
            'session_id' => 'sync-sess-1',
            'request_time_ms' => 45.2,
        ]);

        $client = new AssemblyAIClient('test-key', $mock);
        $result = $client->sync()->transcribe(
            audio: 'fake-audio-bytes',
            config: ['language_code' => 'en'],
            model: SpeechModel::Universal36Pro,
            filename: 'clip.wav',
        );

        $this->assertSame('Hello from sync API.', $result->text);
        $this->assertCount(2, $result->words);
        $this->assertSame('Hello', $result->words[0]->text);
        $this->assertSame(0.985, $result->confidence);
        $this->assertSame(1200, $result->audioDurationMs);
        $this->assertSame('sync-sess-1', $result->sessionId);
        $this->assertSame(45.2, $result->requestTimeMs);

        $req = $mock->getLastRequest();
        $this->assertNotNull($req);
        $this->assertSame('POST', $req->getMethod());
        $this->assertSame('https://sync.assemblyai.com/v1/transcribe', (string) $req->getUri());
        $this->assertSame('universal-3-6-pro', $req->getHeaderLine('X-AAI-Model'));
        $this->assertStringStartsWith('multipart/form-data; boundary=', $req->getHeaderLine('Content-Type'));
    }

    public function testSyncTranscribeLiveWithEuConfig(): void
    {
        $mock = new MockHttpClient();
        $mock->addJsonResponse(200, ['text' => 'Live EU clip.']);

        $client = new AssemblyAIClient(Config::forEu('test-key'), $mock);
        $result = $client->sync()->transcribeLive('live-audio-bytes');

        $this->assertSame('Live EU clip.', $result->text);

        $req = $mock->getLastRequest();
        $this->assertNotNull($req);
        $this->assertSame('https://sync.eu.assemblyai.com/v1/transcribe/live', (string) $req->getUri());
    }

    public function testSyncWarm(): void
    {
        $mock = new MockHttpClient();
        $mock->addStringResponse(200, '');

        $client = new AssemblyAIClient('test-key', $mock);
        $client->sync()->warm();

        $req = $mock->getLastRequest();
        $this->assertNotNull($req);
        $this->assertSame('GET', $req->getMethod());
        $this->assertSame('https://sync.assemblyai.com/v1/warm', (string) $req->getUri());
    }
}
