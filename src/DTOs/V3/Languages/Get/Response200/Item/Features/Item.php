<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V3\Languages\Get\Response200\Item\Features;

use \DeepLSDK\Enums\Status3;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public Status3 $status;
}
