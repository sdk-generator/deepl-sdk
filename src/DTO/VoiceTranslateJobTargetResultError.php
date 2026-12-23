<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VoiceTranslateJobTargetResultError extends DTO
{
    public string $code;

    #[Required]
    public string $message;
}
