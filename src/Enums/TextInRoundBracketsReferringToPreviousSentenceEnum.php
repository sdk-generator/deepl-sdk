<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Text In Round Brackets Referring To Previous Sentence
 *
 * Used by:
 * - ConfiguredRules.Punctuation.Text_in_round_brackets_referring_to_previous_sentence
 */
enum TextInRoundBracketsReferringToPreviousSentenceEnum: string
{
    case AddPeriodAfterClosingRoundBracket = 'add_period_after_closing_round_bracket';
    case AddPeriodBeforeClosingRoundBracket = 'add_period_before_closing_round_bracket';
}
