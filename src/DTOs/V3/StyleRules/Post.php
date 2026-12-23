<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V3\StyleRules;

use \DeepLSDK\Collections\CreateStyleRuleListBodyCustomInstructions;
use \DeepLSDK\DTOs\ConfiguredRules;
use \DeepLSDK\Enums\StyleRuleLanguage;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public ConfiguredRules $configured_rules;

    #[Items(max: 200)]
    public CreateStyleRuleListBodyCustomInstructions $custom_instructions;

    #[Required]
    public StyleRuleLanguage $language;

    #[Required]
    public string $name;
}
