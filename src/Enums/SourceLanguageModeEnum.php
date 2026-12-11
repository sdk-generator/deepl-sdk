<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Controls how the source_language value is used.
 * - `auto`: Treats source language as a hint; server can override
 * - `fixed`: Treats source language as mandatory; server must use this language
 *
 * Used by:
 * - VoiceSourceLanguageMode
 */
enum SourceLanguageModeEnum: string
{
    case Auto = 'auto';
    case Fixed = 'fixed';
}
