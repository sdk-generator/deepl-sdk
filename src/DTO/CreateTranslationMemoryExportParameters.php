<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateTranslationMemoryExportParameters extends DTO
{
    public string $translation_memory_id;
}
