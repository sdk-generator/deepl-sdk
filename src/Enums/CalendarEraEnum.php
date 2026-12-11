<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Calendar Era
 *
 * Used by:
 * - ConfiguredRules.Dates_and_times.Calendar_era
 */
enum CalendarEraEnum: string
{
    case UseBcAndAd = 'use_bc_and_ad';
    case UseBceAndCe = 'use_bce_and_ce';
}
