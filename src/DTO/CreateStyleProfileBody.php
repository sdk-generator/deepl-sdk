<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \DeepLSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateStyleProfileBody extends DTO
{
    public string $description;

    public Strings $glossary_ids;

    public bool $glossary_priority_order_enabled;

    public string $industry;

    #[Required]
    public string $name;

    public Strings $style_rule_ids;

    public Strings $translation_memory_ids;
}
