<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \SDKRuntime\Models\DTO;

final class TranslationMemoryJobSourceFile extends DTO
{
    public int $content_length;

    public string $content_type;
}
