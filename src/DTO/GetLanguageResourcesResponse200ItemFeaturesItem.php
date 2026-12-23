<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \DeepLSDK\Enums\Name2;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetLanguageResourcesResponse200ItemFeaturesItem extends DTO
{
    #[Required]
    public Name2 $name;

    public bool $needs_source_support;

    public bool $needs_target_support;
}
