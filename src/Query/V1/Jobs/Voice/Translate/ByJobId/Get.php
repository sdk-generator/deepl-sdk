<?php
declare(strict_types=1);

namespace DeepLSDK\Query\V1\Jobs\Voice\Translate\ByJobId;

use \DeepLSDK\Collections\V1\Jobs\Voice\Translate\ByJobId\Get\Query\IncludeModel;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public IncludeModel $include;
}
