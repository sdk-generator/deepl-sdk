<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class VoiceTranslateJobParametersRequest extends DTO
{
    public string $source_language;
}
