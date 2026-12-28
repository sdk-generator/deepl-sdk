<?php
declare(strict_types=1);

namespace DeepLSDK\Enums\V3\Languages\Get\Response200\Item\Features;

enum ItemStatus: string
{
    case Beta = 'beta';
    case EarlyAccess = 'early_access';
    case Stable = 'stable';
}
