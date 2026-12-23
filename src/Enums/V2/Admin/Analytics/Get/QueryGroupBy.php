<?php
declare(strict_types=1);

namespace DeepLSDK\Enums\V2\Admin\Analytics\Get;

enum QueryGroupBy: string
{
    case Key = 'key';
    case KeyAndDay = 'key_and_day';
}
