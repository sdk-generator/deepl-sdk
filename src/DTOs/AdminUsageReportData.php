<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\Collections\{KeyAndDayUsageItemArray, KeyUsageItemArray};
use \DeepLSDK\Enums\AdminUsageReportDataGroupBy;
use \SDKRuntime\Models\DTO;

final class AdminUsageReportData extends DTO
{
    public string $end_date;

    public AdminUsageReportDataGroupBy $group_by;

    public KeyAndDayUsageItemArray $key_and_day_usages;

    public KeyUsageItemArray $key_usages;

    public string $start_date;

    public UsageBreakdown $total_usage;
}
