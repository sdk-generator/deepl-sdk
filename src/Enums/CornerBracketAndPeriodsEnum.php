<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Corner Bracket And Periods
 *
 * Used by:
 * - ConfiguredRules.Punctuation.Corner_bracket_and_periods
 */
enum CornerBracketAndPeriodsEnum: string
{
    case AddPeriodAfterClosingCornerBracketAtEndOfSentence = 'add_period_after_closing_corner_bracket_at_end_of_sentence';
}
