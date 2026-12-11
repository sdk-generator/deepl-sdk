<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Approximate Numbers
 *
 * Used by:
 * - ConfiguredRules.Numbers.Approximate_numbers
 */
enum ApproximateNumbersEnum: string
{
    case UseKanjiNumbers = 'use_kanji_numbers';
}
