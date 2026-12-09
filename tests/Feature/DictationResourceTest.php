<?php

declare(strict_types=1);

namespace AssemblyAI\Tests\Feature;

use AssemblyAI\AssemblyAIClient;
use AssemblyAI\Config;
use AssemblyAI\Enums\RewriteMode;
use AssemblyAI\Parameters\DictationParams;
use AssemblyAI\Tests\MockHttpClient;
use PHPUnit\Framework\TestCase;

final class DictationResourceTest extends TestCase
{
    public function testDictationTranscribeWithParams(): void
    {
        $mock = new MockHttpClient();
        $mock->addJsonResponse(200, [
            'text' => 'um move meeting to thursday no friday',
            'llm_response' => 'Move the meeting to Friday.',
            'words' => [
                ['text' => 'um', 'start' => 10, 'end' => 100, 'confidence' => 0.9],
            ],
            'confidence' => 0.95,
            'audio_duration_ms' => 2500,
        ]);

        $client = new AssemblyAIClient('test-key', $mock);
        $params = DictationParams::create()
            ->withRewriteMode(RewriteMode::Smart)
            ->withLlmInstruction('Clean up fillers and keep final intent.')
            ->withLlm([
                'prompt' => 'Rewrite: {{turn}}',
                'temperature' => 0.1,
            ]);

        $res = $client->dictation()->transcribe('audio-bytes', $params);

        $this->assertSame('um move meeting to thursday no friday', $res->text);
        $this->assertSame('Move the meeting to Friday.', $res->llmResponse);
        $this->assertNull($res->llmError);
        $this->assertCount(1, $res->words);
        $this->assertSame(0.95, $res->confidence);
        $this->assertSame(2500, $res->audioDurationMs);

        $req = $mock->getLastRequest();
        $this->assertNotNull($req);
        $this->assertSame('POST', $req->getMethod());
        $this->assertSame('https://dictation.assemblyai.com/v1/transcribe', (string) $req->getUri());
        $body = (string) $req->getBody();
        $this->assertStringContainsString('"rewrite_mode":"smart"', $body);
        $this->assertStringContainsString('"llm_instruction":"Clean up fillers and keep final intent."', $body);
        $this->assertStringContainsString('{{turn}}', $body);
    }

    public function testDictationTranscribeLiveWithLlmErrorFallbackAndEuConfig(): void
    {
        $mock = new MockHttpClient();
        $mock->addJsonResponse(200, [
            'text' => 'verbatim text',
            'llm_response' => null,
            'llm_error' => 'upstream_timeout',
        ]);

        $client = new AssemblyAIClient(Config::forEu('test-key'), $mock);
        $res = $client->dictation()->transcribeLive('pcm-bytes');

        $this->assertSame('verbatim text', $res->text);
        $this->assertNull($res->llmResponse);
        $this->assertSame('upstream_timeout', $res->llmError);

        $req = $mock->getLastRequest();
        $this->assertNotNull($req);
        $this->assertSame('https://dictation.eu.assemblyai.com/v1/transcribe/live', (string) $req->getUri());
    }
}
