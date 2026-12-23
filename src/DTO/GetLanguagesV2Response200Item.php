<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetLanguagesV2Response200Item extends DTO
{
    #[Required]
    public string $language;

    #[Required]
    public string $name;

    public bool $supports_formality;
}
