<?php
declare(strict_types=1);

namespace DeepLSDK\Query;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class GetStyleRuleListsQuery extends QueryParams
{
    public bool $detailed;

    public int $page;

    #[Range(min: 1, max: 25)]
    public int $page_size;
}
