<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\Collections\TranslationMemoryJobResultArray;
use \DeepLSDK\DTOs\TranslationMemoryJob\{Parameters, SourceFile};
use \DeepLSDK\Enums\TranslationMemoryJobOperation;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TranslationMemoryJob extends DTO
{
    #[Required]
    public string $creation_time;

    #[Required]
    public string $job_id;

    #[Required]
    public TranslationMemoryJobOperation $operation;

    #[Required]
    public Parameters $parameters;

    #[Required]
    public string $product;

    #[Required]
    public TranslationMemoryJobResultArray $results;

    public SourceFile $source_file;

    #[Required]
    public string $updated_time;
}
