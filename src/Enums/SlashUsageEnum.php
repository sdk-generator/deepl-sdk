<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Slash Usage
 *
 * Used by:
 * - ConfiguredRules.Punctuation.Slash_usage
 */
enum SlashUsageEnum: string
{
    case DoNotUseSlashToSymbolizeEnglishWordOr = 'do_not_use_slash_to_symbolize_english_word_or';
}
