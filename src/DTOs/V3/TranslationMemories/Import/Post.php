<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V3\TranslationMemories\Import;

use \DeepLSDK\DTOs\V3\TranslationMemories\Import\Post\{Parameters, SourceFile};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public Parameters $parameters;

    #[Required]
    public SourceFile $source_file;
}
