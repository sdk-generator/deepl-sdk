<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V3\Languages\Resources\Get\Response200;

use \DeepLSDK\Collections\GetLanguageResourcesResponse200ItemFeatures;
use \DeepLSDK\Enums\V3\Languages\Resources\Get\Response200\ItemName;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public GetLanguageResourcesResponse200ItemFeatures $features;

    #[Required]
    public ItemName $name;
}
