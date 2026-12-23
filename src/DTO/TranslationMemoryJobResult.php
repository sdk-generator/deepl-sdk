<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \DeepLSDK\Enums\Status;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TranslationMemoryJobResult extends DTO
{
    public string $download_url;

    public TranslationMemoryJobResultError $error;

    public string $expires_at;

    public int $skipped_segment_count;

    #[Required]
    public Status $status;

    public TranslationMemoryJobResultStatusMetadata $status_metadata;

    public string $translation_memory_id;
}
