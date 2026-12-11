<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * The aggregation method used.
 *
 * Used by:
 * - CustomTagUsageReportData.Aggregate_by
 * - V2.Admin.Analytics.CustomTags.Get.Query.Aggregate_by
 */
enum AggregateByEnum: string
{
    case Day = 'day';
    case Period = 'period';
}
