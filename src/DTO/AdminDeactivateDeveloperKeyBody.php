<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AdminDeactivateDeveloperKeyBody extends DTO
{
    #[Required]
    public string $key_id;
}
