<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ApiKeyUsageLimits extends DTO
{
    public float $characters;

    public float $speech_to_speech_milliseconds;

    public float $speech_to_text_milliseconds;
}
