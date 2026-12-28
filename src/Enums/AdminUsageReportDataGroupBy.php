<?php
declare(strict_types=1);

namespace DeepLSDK\Enums;

enum AdminUsageReportDataGroupBy: string
{
    case Key = 'key';
    case KeyAndDay = 'key_and_day';
}
