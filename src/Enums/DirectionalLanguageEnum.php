<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Directional Language
 *
 * Used by:
 * - ConfiguredRules.Style_and_tone.Directional_language
 */
enum DirectionalLanguageEnum: string
{
    case DoNotUseDirectionalLanguage = 'do_not_use_directional_language';
}
