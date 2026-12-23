<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \SDKRuntime\Models\DTO;

final class VoiceTranslateJobParametersRequest extends DTO
{
    public string $source_language;
}
