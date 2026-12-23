<?php
declare(strict_types=1);

namespace DeepLSDK\Query;

use \DeepLSDK\Enums\GroupBy;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class AdminGetAnalyticsQuery extends QueryParams
{
    #[Required]
    public string $end_date;

    public GroupBy $group_by;

    #[Required]
    public string $start_date;
}
