<?php
declare(strict_types=1);

namespace DeepLSDK\Enums\UsageResponse\Products;

enum ItemBillingUnit: string
{
    case Characters = 'characters';
    case Minutes = 'minutes';
}
