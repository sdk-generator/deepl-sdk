<?php
declare(strict_types=1);

namespace DeepLSDK\Enums\ConfiguredRules;

enum NumbersDecimalNumbersLessThanOne: string
{
    case AlwaysUse0BeforeDecimalSeparator = 'always_use_0_before_decimal_separator';
}
