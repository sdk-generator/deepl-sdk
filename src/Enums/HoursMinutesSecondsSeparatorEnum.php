<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Hours Minutes Seconds Separator
 *
 * Used by:
 * - ConfiguredRules.Dates_and_times.Hours_minutes_seconds_separator
 */
enum HoursMinutesSecondsSeparatorEnum: string
{
    case UseColon = 'use_colon';
    case UsePeriod = 'use_period';
}
