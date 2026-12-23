<?php
declare(strict_types=1);

namespace DeepLSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class ListStyleProfilesQuery extends QueryParams
{
    public int $page;

    public int $page_size;
}
