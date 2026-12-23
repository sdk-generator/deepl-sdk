<?php
declare(strict_types=1);

namespace DeepLSDK\Query;

use \DeepLSDK\Enums\AggregateBy;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class AdminGetCustomTagAnalyticsQuery extends QueryParams
{
    public AggregateBy $aggregate_by;

    #[Required]
    public string $end_date;

    public int $page;

    #[Required]
    public string $start_date;
}
