<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\Collections\{AdminUsageReportDataKeyAndDayUsages, AdminUsageReportDataKeyUsages};
use \DeepLSDK\Enums\GroupBy;
use \SDKRuntime\Models\DTO;

final class AdminUsageReportData extends DTO
{
    public string $end_date;

    public GroupBy $group_by;

    public AdminUsageReportDataKeyAndDayUsages $key_and_day_usages;

    public AdminUsageReportDataKeyUsages $key_usages;

    public string $start_date;

    public UsageBreakdown $total_usage;
}
