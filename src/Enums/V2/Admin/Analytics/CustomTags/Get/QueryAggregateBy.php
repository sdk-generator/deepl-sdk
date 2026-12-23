<?php
declare(strict_types=1);

namespace DeepLSDK\Enums\V2\Admin\Analytics\CustomTags\Get;

enum QueryAggregateBy: string
{
    case Day = 'day';
    case Period = 'period';
}
