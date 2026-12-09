<?php

declare(strict_types=1);

namespace AssemblyAI\Enums;

/**
 * Rewrite model tier for the Dictation API.
 */
enum RewriteMode: string
{
    case Fast = 'fast';
    case Smart = 'smart';
}
