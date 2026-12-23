<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateTranslationMemoryImportResponse202 extends DTO
{
    #[Required]
    public string $expires_at;

    #[Required]
    public string $job_id;

    #[Required]
    public string $upload_url;
}
