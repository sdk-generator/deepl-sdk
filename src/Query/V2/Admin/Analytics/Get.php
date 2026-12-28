<?php
declare(strict_types=1);

namespace DeepLSDK\Query\V2\Admin\Analytics;

use \DeepLSDK\Enums\AdminUsageReportDataGroupBy;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public string $end_date;

    public AdminUsageReportDataGroupBy $group_by;

    #[Required]
    public string $start_date;
}
