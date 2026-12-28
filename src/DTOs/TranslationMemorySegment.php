<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\Collections\TranslationMemoryTargetSegmentArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TranslationMemorySegment extends DTO
{
    public string $creation_time;

    public string $last_used_time;

    #[Required]
    public string $source_segment_id;

    #[Required]
    public string $source_text;

    #[Required]
    public TranslationMemoryTargetSegmentArray $targets;

    public string $updated_time;
}
