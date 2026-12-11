<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Number Separator
 *
 * Used by:
 * - ConfiguredRules.Numbers.Number_separator
 */
enum NumberSeparatorEnum: string
{
    case DoNotUseChineseCommaToSeparateNumbersIndicatingApproximateValue = 'do_not_use_chinese_comma_to_separate_numbers_indicating_approximate_value';
    case UseChineseCommaToSeparateNumbersInAbbreviations = 'use_chinese_comma_to_separate_numbers_in_abbreviations';
}
