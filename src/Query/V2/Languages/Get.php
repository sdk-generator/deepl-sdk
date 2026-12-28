<?php
declare(strict_types=1);

namespace DeepLSDK\Query\V2\Languages;

use \DeepLSDK\Enums\V2\Languages\Get\QueryType;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public QueryType $type;
}
