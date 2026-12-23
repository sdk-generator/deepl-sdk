<?php
declare(strict_types=1);

namespace DeepLSDK\Enums;

enum Status3: string
{
    case Beta = 'beta';
    case EarlyAccess = 'early_access';
    case Stable = 'stable';
}
