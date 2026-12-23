<?php
declare(strict_types=1);

namespace DeepLSDK\Query;

use \DeepLSDK\Enums\Type2;
use \SDKRuntime\Request\QueryParams;

final class GetLanguagesV2Query extends QueryParams
{
    public Type2 $type;
}
