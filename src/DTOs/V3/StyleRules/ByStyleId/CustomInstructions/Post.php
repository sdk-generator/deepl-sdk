<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V3\StyleRules\ByStyleId\CustomInstructions;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required, Length(max: 100)]
    public string $label;

    #[Required, Length(max: 300)]
    public string $prompt;

    public string $source_language;
}
