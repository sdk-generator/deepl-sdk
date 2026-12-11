<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Large Sums Of Money Format
 *
 * Used by:
 * - ConfiguredRules.Numbers.Large_sums_of_money_format
 */
enum LargeSumsOfMoneyFormatEnum: string
{
    case UseAmountFollowedByAbbreviationForMillionOrBillionWithoutSpace = 'use_amount_followed_by_abbreviation_for_million_or_billion_without_space';
    case UseAmountFollowedBySpaceThenAbbreviationForMillionOrBillion = 'use_amount_followed_by_space_then_abbreviation_for_million_or_billion';
    case UseAmountFollowedBySpaceThenEnglishWordMillionOrBillion = 'use_amount_followed_by_space_then_english_word_million_or_billion';
}
