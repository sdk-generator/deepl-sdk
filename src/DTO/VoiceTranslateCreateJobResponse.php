<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VoiceTranslateCreateJobResponse extends DTO
{
    #[Required]
    public string $job_id;

    #[Required]
    public string $signature;

    public string $signed_upload_url;

    #[Required]
    public string $upload_url;
}
