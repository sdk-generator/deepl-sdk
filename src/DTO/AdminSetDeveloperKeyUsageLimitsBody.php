<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AdminSetDeveloperKeyUsageLimitsBody extends DTO
{
    public float $characters;

    #[Required]
    public string $key_id;

    public float $speech_to_speech_milliseconds;

    public float $speech_to_text_milliseconds;
}
