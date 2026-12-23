<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\Collections\CustomTagUsageReportDataUsage;
use \DeepLSDK\Enums\CustomTagUsageReportDataAggregateBy;
use \SDKRuntime\Models\DTO;

final class CustomTagUsageReportData extends DTO
{
    public CustomTagUsageReportDataAggregateBy $aggregate_by;

    public string $end_date;

    public ?int $next_page;

    public string $start_date;

    public CustomTagUsageReportDataUsage $usage;
}
