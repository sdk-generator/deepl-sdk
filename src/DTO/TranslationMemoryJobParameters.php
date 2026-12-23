<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \SDKRuntime\Models\DTO;

final class TranslationMemoryJobParameters extends DTO
{
    public string $display_name;

    public string $translation_memory_id;
}
