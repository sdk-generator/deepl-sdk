<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \DeepLSDK\Collections\Strings;
use \SDKRuntime\Models\DTO;

final class UpdateStyleProfileBody extends DTO
{
    public string $description;

    public Strings $glossary_ids;

    public bool $glossary_priority_order_enabled;

    public string $industry;

    public string $name;

    public Strings $style_rule_ids;

    public Strings $translation_memory_ids;
}
