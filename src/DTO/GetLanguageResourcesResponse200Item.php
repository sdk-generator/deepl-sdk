<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \DeepLSDK\Collections\GetLanguageResourcesResponse200ItemFeatures;
use \DeepLSDK\Enums\Name;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetLanguageResourcesResponse200Item extends DTO
{
    #[Required]
    public GetLanguageResourcesResponse200ItemFeatures $features;

    #[Required]
    public Name $name;
}
