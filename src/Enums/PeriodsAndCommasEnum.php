<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Periods And Commas
 *
 * Used by:
 * - ConfiguredRules.Punctuation.Periods_and_commas
 */
enum PeriodsAndCommasEnum: string
{
    case UseFullWidthJapanesePeriodsAndFullWidthJapaneseCommas = 'use_full_width_japanese_periods_and_full_width_japanese_commas';
    case UseFullWidthJapanesePeriodsAndFullWidthNonJapaneseCommas = 'use_full_width_japanese_periods_and_full_width_non_japanese_commas';
    case UseFullWidthNonJapanesePeriodsAndFullWidthJapaneseCommas = 'use_full_width_non_japanese_periods_and_full_width_japanese_commas';
    case UseFullWidthNonJapanesePeriodsAndFullWidthNonJapaneseCommas = 'use_full_width_non_japanese_periods_and_full_width_non_japanese_commas';
}
