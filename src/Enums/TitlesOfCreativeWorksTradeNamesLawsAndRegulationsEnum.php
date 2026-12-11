<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Titles Of Creative Works Trade Names Laws And Regulations
 *
 * Used by:
 * - ConfiguredRules.Punctuation.Titles_of_creative_works_trade_names_laws_and_regulations
 */
enum TitlesOfCreativeWorksTradeNamesLawsAndRegulationsEnum: string
{
    case UseSingleAngleBrackets = 'use_single_angle_brackets';
    case UseSingleCornerBrackets = 'use_single_corner_brackets';
    case UseSingleStraightQuotationMarks = 'use_single_straight_quotation_marks';
}
