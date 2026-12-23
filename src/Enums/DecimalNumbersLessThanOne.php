<?php
declare(strict_types=1);

namespace DeepLSDK\Enums;

enum DecimalNumbersLessThanOne: string
{
    case AlwaysUse0BeforeDecimalSeparator = 'always_use_0_before_decimal_separator';
}
