<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Writing Dates
 *
 * Used by:
 * - ConfiguredRules.Dates_and_times.Writing_dates
 */
enum WritingDatesEnum: string
{
    case UseDdSpaceSpelledOutMonthSpaceYyyy = 'use_dd_space_spelled_out_month_space_yyyy';
    case UseNumerals = 'use_numerals';
}
