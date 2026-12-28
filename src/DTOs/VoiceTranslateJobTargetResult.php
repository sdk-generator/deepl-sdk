<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\DTOs\VoiceTranslateJobTargetResult\Error;
use \DeepLSDK\Enums\ResultStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VoiceTranslateJobTargetResult extends DTO
{
    public string $download_url;

    public Error $error;

    public string $signature;

    public string $signed_download_url;

    #[Required]
    public ResultStatus $status;
}
