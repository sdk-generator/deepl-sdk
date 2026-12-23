<?php
declare(strict_types=1);

namespace DeepLSDK\Query;

use \DeepLSDK\Collections\IncludeModelQueryInclude;
use \SDKRuntime\Request\QueryParams;

final class IncludeModelQuery extends QueryParams
{
    public IncludeModelQueryInclude $include;
}
