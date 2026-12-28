<?php
declare(strict_types=1);

namespace DeepLSDK\Query\V2\Admin\Analytics\CustomTags;

use \DeepLSDK\Enums\CustomTagUsageReportDataAggregateBy;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public CustomTagUsageReportDataAggregateBy $aggregate_by;

    #[Required]
    public string $end_date;

    public int $page;

    #[Required]
    public string $start_date;
}
