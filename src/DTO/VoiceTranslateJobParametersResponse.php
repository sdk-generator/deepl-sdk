<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \SDKRuntime\Models\DTO;

final class VoiceTranslateJobParametersResponse extends DTO
{
    public string $source_language;
}
