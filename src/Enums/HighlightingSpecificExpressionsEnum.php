<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Highlighting Specific Expressions
 *
 * Used by:
 * - ConfiguredRules.Punctuation.Highlighting_specific_expressions
 */
enum HighlightingSpecificExpressionsEnum: string
{
    case UseSingleCurlyQuotationMarks = 'use_single_curly_quotation_marks';
    case UseSingleStraightQuotationMarks = 'use_single_straight_quotation_marks';
}
