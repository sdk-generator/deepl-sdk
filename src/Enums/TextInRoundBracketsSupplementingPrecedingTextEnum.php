<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Text In Round Brackets Supplementing Preceding Text
 *
 * Used by:
 * - ConfiguredRules.Punctuation.Text_in_round_brackets_supplementing_preceding_text
 */
enum TextInRoundBracketsSupplementingPrecedingTextEnum: string
{
    case AddPeriodAfterClosingRoundBracket = 'add_period_after_closing_round_bracket';
}
