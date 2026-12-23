<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\Collections\StyleRuleListCustomInstructions;
use \DeepLSDK\Enums\StyleRuleLanguage;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StyleRuleList extends DTO
{
    public ConfiguredRules $configured_rules;

    #[Required]
    public string $creation_time;

    public StyleRuleListCustomInstructions $custom_instructions;

    #[Required]
    public StyleRuleLanguage $language;

    #[Required]
    public string $name;

    #[Required]
    public string $style_id;

    #[Required]
    public string $updated_time;

    #[Required]
    public int $version;
}
