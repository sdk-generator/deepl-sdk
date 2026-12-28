<?php
declare(strict_types=1);

namespace DeepLSDK\Enums\ConfiguredRules;

enum PunctuationHighlightingSpecificExpressions: string
{
    case UseSingleCurlyQuotationMarks = 'use_single_curly_quotation_marks';
    case UseSingleStraightQuotationMarks = 'use_single_straight_quotation_marks';
}
