# Changelog

All notable changes to `alex-volga/assemblyai-php` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.4.0] - 2026-12-09

### Added
- **Sync Speech-to-Text API** support via `$client->sync()` (`SyncResource`, `SyncTranscript`):
  - Single-request transcription for finished recordings (`transcribe()`, `POST /v1/transcribe`), live audio (`transcribeLive()`, `POST /v1/transcribe/live`), and connection pre-warming (`warm()`, `GET /v1/warm`).
  - `X-AAI-Model` header support and global/US/EU `syncBaseUrl` configuration in `Config`.
- **Dictation API** support via `$client->dictation()` (`DictationResource`, `DictationParams`, `DictationResponse`, `RewriteMode`):
  - Single-request transcription + LLM cleanup/rewrite for finished recordings (`transcribe()`, `POST /v1/transcribe`) and live audio (`transcribeLive()`, `POST /v1/transcribe/live`).
  - Support for `rewrite_mode` (`fast` / `smart`), `llm_instruction`, and `llm` (LLM Gateway chat completions / saved prompts), plus `llm_response` and `llm_error` response fields.
  - Global/US/EU `dictationBaseUrl` configuration in `Config`.
- **New Speech Models & Domains:**
  - Added `SpeechModel::AssemblyAIStt37` (`assemblyai-stt-3-7`), `AssemblyAIStt37Realtime`, `AssemblyAIStt37RealtimeAgent`, and `Universal36Pro` (`universal-3-6-pro`).
  - Added `Domain` enum (`MedicalV1`, `VeterinaryV1`) for `TranscriptParams::withDomain()`.
- **Speech Understanding Builders:**
  - Added `TranscriptParams::withSpeakerIdentification()`, `withTranslation()`, and `withCustomFormatting()`.
  - Added `translatedTexts` (`translated_texts`) to `Transcript` and `Utterance`.
- **Diarization & Multichannel Response Fields:**
  - Added `speakerConfidence` (`speaker_confidence`) to `Word` and `Utterance`.
  - Added `channel` to `Utterance` for multichannel + diarization responses.
- **Rate-Limit Handling on Polling:**
  - Added `Retry-After` parsing to `RateLimitException` and automatic rate-limit backoff in `TranscriptResource::waitUntilReady()`.
- Added `HttpClient::postMultipart()` for multipart/form-data requests.

### Changed
- Updated `HttpClient::SDK_VERSION` to `1.4.0`.
- Deprecated `LemurResource` and `AssemblyAIClient::lemur()` (LeMUR was retired on March 31, 2026).
- Deprecated `SpeechModel::Universal36ProPreview` and `SpeechModel::Universal3Pro`.

## [1.3.0] - 2026-11-06

### Added
- Complete alignment of `TranscriptParams` with the official AssemblyAI `POST /v2/transcript` specification.
- Expanded `PiiPolicy` enum with all 54 official AssemblyAI PII redaction policies (e.g. `LocationAddress`, `LocationCity`, `MedicalCondition`, `Drug`, `AccountNumber`, `BloodType`, etc.).
- Support for `domain` parameter (e.g., Medical Mode via `withDomain('medical-v1')`).
- Support for `multichannel` transcription (`withMultichannel()`), replacing deprecated `dual_channel`.
- Support for `language_codes` (code switching), `language_confidence_threshold`, and `language_detection_options`.
- Support for `content_safety_confidence` in `withContentSafety()`.
- Support for `speaker_options` (`min_speakers_expected`, `max_speakers_expected`, `include_speaker_confidence`) via `withSpeakerOptions()` and `withSpeakerLabels()`.
- Support for advanced PII Redaction options (`redact_pii_audio_quality`, `redact_pii_audio_options`, `redact_pii_return_unredacted`, `redact_static_entities`).
- Support for `speech_threshold`, `temperature`, `remove_audio_tags`, `disfluencies`, `filter_profanity`, and `custom_spelling`.
- Added `$multichannel` and `$audioChannels` to `Transcript` value object.

### Fixed
- Fixed invalid `redact_pii_sub` value: corrected `PiiSubstitution::EntityName = 'entity_name'` (was `entity_type`), resolving API validation error.
- Backward compatibility aliases: `PiiSubstitution::EntityType` and `PiiPolicy::PhysicalAddress`, `PiiPolicy::Pin` now safely map to their valid API equivalents.

## [1.2.0] - 2026-11-06

### Added
- Migration to AssemblyAI's LLM-powered Speech Understanding architecture for Summarization and Auto Chapters.
- Added `SummaryEffort` enum (`low`, `medium`).
- Added `TranscriptParams::withSpeechUnderstanding()` for direct Speech Understanding configuration.
- Added `TranscriptParams::withSummarization(..., effort: ...)` with `effort` parameter support.
- Added `$speechUnderstanding` property to `Transcript` value object.
- Added `$text` property to `AutoChapter` value object and made `$gist` optional with fallback to `$headline`.

### Changed
- `TranscriptParams::withAutoChapters()` and `withSummarization()` now seamlessly output `speech_understanding.request.summarization` without deprecated top-level flags.
- Legacy `auto_chapters` and `summarization` parameters passed via `extra` are automatically migrated and removed from top-level payload.
- `Transcript::fromArray()` parses topic-based summaries from `speech_understanding.response.summarization` into `$transcript->chapters` and generates combined `$transcript->summary`.
- Deprecated `SummaryModel` enum and legacy `SummaryType` cases (`headline`, `gist`, `bullets_verbose`), automatically mapping them to modern types (`bullets` or `paragraph`).

## [1.1.0] - 2026-11-06

### Added
- Support for `speech_models` parameter with fallback list configuration via `TranscriptParams::withSpeechModels()`.
- Added `SpeechModel::Universal35Pro` (`universal-3-5-pro`) and `SpeechModel::Universal36ProPreview` (`universal-3-6-pro-preview`) enum cases.
- Added `speechModelUsed` and `speechModels` properties to `Transcript` value object.

### Changed
- Migrated API request serialization to use `speech_models` instead of deprecated `speech_model`.
- Preserved backward compatibility for `TranscriptParams::withSpeechModel()`, automatically mapping to the `speech_models` array.
- Automatic migration of legacy `speech_model` key in `extra` parameters.
- Updated `examples/transcribe.php` and `README.md` to use current models (`Universal35Pro` with `Universal2` fallback).

### Removed
- Removed deprecated Conformer models `SpeechModel::Best` (`best`) and `SpeechModel::Nano` (`nano`) which are no longer supported by the AssemblyAI API.

## [1.0.0] - 2026-10-20

### Added
- Modern PHP 8.3+ SDK architecture for AssemblyAI API.
- PSR-7, PSR-17, and PSR-18 compliant HTTP layer with zero mandatory client lock-in (bundled with Guzzle 7).
- Full Transcripts API support (upload, create, poll, get, delete, word search, sentences, paragraphs).
- Export subtitles to SRT and VTT formats.
- Speaker Diarization and Audio Intelligence features (Auto Chapters, Sentiment Analysis, Entity Detection, Summarization, Content Safety).
- PII Redaction & Redacted Audio support.
- LeMUR integration (Summary, Q&A, Action Items, Custom Tasks).
- Real-time temporary WebSocket token generation.
- Complete unit and feature test suite with 100% mocked HTTP isolation.
- Static analysis with PHPStan at level 8.
- GitHub Actions CI workflow for PHP 8.3 and 8.4.
