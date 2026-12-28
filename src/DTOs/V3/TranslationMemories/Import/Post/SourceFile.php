<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V3\TranslationMemories\Import\Post;

use \SDKRuntime\Attributes\{Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class SourceFile extends DTO
{
    #[Required, Range(min: 1)]
    public int $content_length;

    #[Length(max: 127)]
    public string $content_type;

    #[Required, Length(max: 100)]
    public string $file_name;
}
