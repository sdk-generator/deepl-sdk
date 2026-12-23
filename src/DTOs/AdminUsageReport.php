<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class AdminUsageReport extends DTO
{
    public AdminUsageReportData $usage_report;
}
