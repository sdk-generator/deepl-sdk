<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V3\StyleRules;

use \DeepLSDK\Collections\V3\StyleRules\Post\CustomInstructions;
use \DeepLSDK\DTOs\ConfiguredRules;
use \DeepLSDK\Enums\StyleRuleLanguage;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public ConfiguredRules $configured_rules;

    #[Length(max: 200)]
    public CustomInstructions $custom_instructions;

    #[Required]
    public StyleRuleLanguage $language;

    #[Required]
    public string $name;
}
