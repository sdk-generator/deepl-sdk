<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V2\Admin\DeveloperKeys\Deactivate;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Put extends DTO
{
    #[Required]
    public string $key_id;
}
