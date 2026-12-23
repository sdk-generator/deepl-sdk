<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CreateStyleRuleListBodyCustomInstructionsItem extends DTO
{
    #[Required]
    public string $label;

    #[Required, Length(max: 300)]
    public string $prompt;

    public string $source_language;
}
