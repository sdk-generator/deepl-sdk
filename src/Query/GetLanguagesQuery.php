<?php
declare(strict_types=1);

namespace DeepLSDK\Query;

use \DeepLSDK\Collections\GetLanguagesQueryInclude;
use \DeepLSDK\Enums\Resource;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class GetLanguagesQuery extends QueryParams
{
    public GetLanguagesQueryInclude $include;

    #[Required]
    public Resource $resource;
}
