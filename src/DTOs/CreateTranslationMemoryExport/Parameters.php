<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\CreateTranslationMemoryExport;

use \SDKRuntime\Models\DTO;

final class Parameters extends DTO
{
    public string $translation_memory_id;
}
