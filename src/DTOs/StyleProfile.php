<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StyleProfile extends DTO
{
    #[Required]
    public string $creation_time;

    public string $description;

    #[Required]
    public Strings $glossary_ids;

    #[Required]
    public bool $glossary_priority_order_enabled;

    public string $industry;

    #[Required]
    public string $name;

    #[Required]
    public string $style_profile_id;

    #[Required]
    public Strings $style_rule_ids;

    #[Required]
    public Strings $translation_memory_ids;

    #[Required]
    public string $updated_time;
}
