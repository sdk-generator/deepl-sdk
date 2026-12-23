<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\VoiceTranslateJobTargetResult;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Error extends DTO
{
    public string $code;

    #[Required]
    public string $message;
}
