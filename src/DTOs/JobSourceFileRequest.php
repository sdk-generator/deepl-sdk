<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\Enums\VoiceTranslateJobSourceContentType;
use \SDKRuntime\Attributes\{Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class JobSourceFileRequest extends DTO
{
    #[Required, Range(min: 1, max: 1073741824)]
    public int $content_length;

    #[Required]
    public VoiceTranslateJobSourceContentType $content_type;

    #[Required, Length(min: 1)]
    public string $name;
}
