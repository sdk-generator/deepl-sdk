<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AdminRenameDeveloperKeyBody extends DTO
{
    #[Required]
    public string $key_id;

    #[Required]
    public string $label;
}
