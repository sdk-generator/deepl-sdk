<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Country Names
 *
 * Used by:
 * - ConfiguredRules.Style_and_tone.Country_names
 */
enum CountryNamesEnum: string
{
    case UseLongForm = 'use_long_form';
    case UseShortForm = 'use_short_form';
}
