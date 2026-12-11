<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Single Digit Days And Months
 *
 * Used by:
 * - ConfiguredRules.Dates_and_times.Single_digit_days_and_months
 * - ConfiguredRules.Dates_and_times.Single_digit_hours
 */
enum SingleDigitDaysAndMonthsEnum: string
{
    case DoNotUseLeadingZero = 'do_not_use_leading_zero';
    case UseLeadingZero = 'use_leading_zero';
}
