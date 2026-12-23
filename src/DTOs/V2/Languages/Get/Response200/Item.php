<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V2\Languages\Get\Response200;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public string $language;

    #[Required]
    public string $name;

    public bool $supports_formality;
}
