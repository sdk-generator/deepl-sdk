<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V3\Languages\Resources\Get\Response200\Item\Features;

use \DeepLSDK\Enums\V3\Languages\Resources\Get\Response200\Item\Features\ItemName;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public ItemName $name;

    public bool $needs_source_support;

    public bool $needs_target_support;
}
