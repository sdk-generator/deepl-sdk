<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V3\Languages\Resources\Get\Response200;

use \DeepLSDK\Collections\V3\Languages\Resources\Get\Response200\Item\Features;
use \DeepLSDK\Enums\V3\Languages\Resources\Get\Response200\ItemName;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public Features $features;

    #[Required]
    public ItemName $name;
}
