<?php
declare(strict_types=1);

namespace DeepLSDK\Query\V3\StyleProfiles;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public int $page;

    public int $page_size;
}
