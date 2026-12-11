<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Full Sentence In Round Brackets
 *
 * Used by:
 * - ConfiguredRules.Punctuation.Full_sentence_in_round_brackets
 */
enum FullSentenceInRoundBracketsEnum: string
{
    case AddPeriodBeforeClosingRoundBracket = 'add_period_before_closing_round_bracket';
}
