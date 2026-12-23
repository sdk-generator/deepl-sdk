<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V3\Languages\Get\Response200;

use \DeepLSDK\Collections\GetLanguagesResponse200ItemFeatures;
use \DeepLSDK\Enums\V3\Languages\Get\Response200\ItemStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public GetLanguagesResponse200ItemFeatures $features;

    #[Required]
    public string $lang;

    #[Required]
    public string $name;

    #[Required]
    public ItemStatus $status;

    #[Required]
    public bool $usable_as_source;

    #[Required]
    public bool $usable_as_target;
}
