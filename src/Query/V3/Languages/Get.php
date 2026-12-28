<?php
declare(strict_types=1);

namespace DeepLSDK\Query\V3\Languages;

use \DeepLSDK\Collections\V3\Languages\Get\Query\IncludeModel;
use \DeepLSDK\Enums\V3\Languages\Get\QueryResource;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public IncludeModel $include;

    #[Required]
    public QueryResource $resource;
}
