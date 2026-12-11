<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Corner Brackets And Periods
 *
 * Used by:
 * - ConfiguredRules.Punctuation.Corner_brackets_and_periods
 */
enum CornerBracketsAndPeriodsEnum: string
{
    case DoNotAddPeriodBeforeClosingCornerBracketWhenSentenceContinues = 'do_not_add_period_before_closing_corner_bracket_when_sentence_continues';
}
