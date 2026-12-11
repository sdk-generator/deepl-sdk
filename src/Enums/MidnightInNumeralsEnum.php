<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Midnight In Numerals
 *
 * Used by:
 * - ConfiguredRules.Dates_and_times.Midnight_in_numerals
 */
enum MidnightInNumeralsEnum: string
{
    case Use0000 = 'use_00_00';
    case Use2400 = 'use_24_00';
}
