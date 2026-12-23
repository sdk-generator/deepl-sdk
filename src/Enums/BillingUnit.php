<?php
declare(strict_types=1);

namespace DeepLSDK\Enums;

enum BillingUnit: string
{
    case Characters = 'characters';
    case Minutes = 'minutes';
}
