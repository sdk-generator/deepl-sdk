<?php
declare(strict_types=1);

namespace DeepLSDK\Query;

use \DeepLSDK\Enums\V2\Languages\Get\QueryType;
use \SDKRuntime\Request\QueryParams;

final class GetLanguagesV2Query extends QueryParams
{
    public QueryType $type;
}
