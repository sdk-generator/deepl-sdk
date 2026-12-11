<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Explanatory Note Indicator
 *
 * Used by:
 * - ConfiguredRules.Punctuation.Explanatory_note_indicator
 */
enum ExplanatoryNoteIndicatorEnum: string
{
    case UseDoubleEmDash = 'use_double_em_dash';
    case UseParentheses = 'use_parentheses';
}
