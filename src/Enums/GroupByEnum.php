<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * The grouping method used, if any.
 *
 * Used by:
 * - AdminUsageReportData.Group_by
 * - V2.Admin.Analytics.Get.Query.Group_by
 */
enum GroupByEnum: string
{
    case Key = 'key';
    case KeyAndDay = 'key_and_day';
}
