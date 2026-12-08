<?php

declare(strict_types=1);

namespace DeepLSDK\DTOs\V3\TranslationMemories\Import;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'source_file',
    ];

    public \DeepLSDK\DTOs\V3\TranslationMemories\Import\Post\ImportParametersDTO $parameters;
    public \DeepLSDK\DTOs\V3\TranslationMemories\Import\Post\SourceFileDTO $source_file;
}
