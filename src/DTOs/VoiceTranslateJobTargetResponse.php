<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\Enums\VoiceTranslateJobTargetOutputType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VoiceTranslateJobTargetResponse extends DTO
{
    #[Required]
    public string $language;

    #[Required]
    public VoiceTranslateJobTargetOutputType $type;
}
