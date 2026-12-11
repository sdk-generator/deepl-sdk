<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Years
 *
 * Used by:
 * - ConfiguredRules.Dates_and_times.Years
 */
enum YearsEnum: string
{
    case UseApostropheYy = 'use_apostrophe_yy';
    case UseCommonEra = 'use_common_era';
    case UseJapaneseImperialEra = 'use_japanese_imperial_era';
    case UseYyyy = 'use_yyyy';
}
