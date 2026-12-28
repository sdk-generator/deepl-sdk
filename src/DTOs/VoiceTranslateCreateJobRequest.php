<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\Collections\VoiceTranslateJobTargetRequestArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class VoiceTranslateCreateJobRequest extends DTO
{
    public VoiceTranslateJobParametersRequest $parameters;

    #[Required]
    public JobSourceFileRequest $source_file;

    #[Required, Length(min: 1)]
    public VoiceTranslateJobTargetRequestArray $targets;
}
