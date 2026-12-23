<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V3\TranslationMemories\Import\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Response202 extends DTO
{
    #[Required]
    public string $expires_at;

    #[Required]
    public string $job_id;

    #[Required]
    public string $upload_url;
}
