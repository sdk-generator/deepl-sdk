<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Round Brackets
 *
 * Used by:
 * - ConfiguredRules.Punctuation.Round_brackets
 */
enum RoundBracketsEnum: string
{
    case UseFullWidthRoundBrackets = 'use_full_width_round_brackets';
    case UseHalfWidthRoundBrackets = 'use_half_width_round_brackets';
}
