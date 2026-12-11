<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Hours Minutes Separator
 *
 * Used by:
 * - ConfiguredRules.Dates_and_times.Hours_minutes_separator
 */
enum HoursMinutesSeparatorEnum: string
{
    case UseColonWithoutSpaces = 'use_colon_without_spaces';
    case UseLetterHWithRegularSpaceOnEitherSide = 'use_letter_h_with_regular_space_on_either_side';
    case UseLetterHWithoutSpaces = 'use_letter_h_without_spaces';
}
