<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\TranslationMemoryJob;

use \SDKRuntime\Models\DTO;

final class SourceFile extends DTO
{
    public int $content_length;

    public string $content_type;
}
