<?php
declare(strict_types=1);

namespace DeepLSDK\Query\V1\Jobs\Voice\Translate;

use \DeepLSDK\Collections\V1\Jobs\Voice\Translate\Post\Query\IncludeModel;
use \SDKRuntime\Request\QueryParams;

final class Post extends QueryParams
{
    public IncludeModel $include;
}
