<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VoiceStreamingResponse extends DTO
{
    public string $session_id;

    #[Required]
    public string $streaming_url;

    #[Required]
    public string $token;
}
