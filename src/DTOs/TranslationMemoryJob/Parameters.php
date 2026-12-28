<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\TranslationMemoryJob;

use \SDKRuntime\Models\DTO;

final class Parameters extends DTO
{
    public string $display_name;

    public string $translation_memory_id;
}
