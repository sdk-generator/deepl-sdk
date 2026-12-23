<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\Enums\TranslationMemoryTargetLanguage;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TranslationMemoryTargetSegment extends DTO
{
    public string $creation_time;

    public string $last_used_time;

    #[Required]
    public TranslationMemoryTargetLanguage $target_language;

    #[Required]
    public string $target_segment_id;

    #[Required]
    public string $target_text;

    public string $updated_time;
}
