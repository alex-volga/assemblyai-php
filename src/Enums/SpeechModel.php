<?php

declare(strict_types=1);

namespace AssemblyAI\Enums;

enum SpeechModel: string
{
    case AssemblyAIStt37 = 'assemblyai-stt-3-7';
    case AssemblyAIStt37Realtime = 'assemblyai-stt-3-7-realtime';
    case AssemblyAIStt37RealtimeAgent = 'assemblyai-stt-3-7-realtime-agent';
    case Universal36Pro = 'universal-3-6-pro';
    case Universal35Pro = 'universal-3-5-pro';
    /** @deprecated Use Universal36Pro instead. */
    case Universal36ProPreview = 'universal-3-6-pro-preview';
    /** @deprecated Replaced by Universal35Pro and AssemblyAIStt37. */
    case Universal3Pro = 'universal-3-pro';
    case Universal2 = 'universal-2';
}
