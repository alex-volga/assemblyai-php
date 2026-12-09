<?php

declare(strict_types=1);

namespace AssemblyAI\Enums;

/**
 * Specialized domain models for pre-recorded transcription.
 */
enum Domain: string
{
    case MedicalV1 = 'medical-v1';
    case VeterinaryV1 = 'veterinary-v1';
}
