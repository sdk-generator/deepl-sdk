<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\DTOs\TranslationMemoryJobResult\{Error, StatusMetadata};
use \DeepLSDK\Enums\TranslationMemoryJobResultStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TranslationMemoryJobResult extends DTO
{
    public string $download_url;

    public Error $error;

    public string $expires_at;

    public int $skipped_segment_count;

    #[Required]
    public TranslationMemoryJobResultStatus $status;

    public StatusMetadata $status_metadata;

    public string $translation_memory_id;
}
