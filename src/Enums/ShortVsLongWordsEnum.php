<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Short Vs Long Words
 *
 * Used by:
 * - ConfiguredRules.Style_and_tone.Short_vs_long_words
 */
enum ShortVsLongWordsEnum: string
{
    case UseShortWords = 'use_short_words';
}
