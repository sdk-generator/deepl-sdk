<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \DeepLSDK\Enums\Status3;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetLanguagesResponse200ItemFeaturesItem extends DTO
{
    #[Required]
    public Status3 $status;
}
