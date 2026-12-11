<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Decimal Numbers Less Than One
 *
 * Used by:
 * - ConfiguredRules.Numbers.Decimal_numbers_less_than_one
 */
enum DecimalNumbersLessThanOneEnum: string
{
    case AlwaysUse0BeforeDecimalSeparator = 'always_use_0_before_decimal_separator';
}
