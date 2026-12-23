<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\Collections\VoiceTranslateCreateJobRequestTargets;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class VoiceTranslateCreateJobRequest extends DTO
{
    public VoiceTranslateJobParametersRequest $parameters;

    #[Required]
    public JobSourceFileRequest $source_file;

    #[Required, Items(min: 1)]
    public VoiceTranslateCreateJobRequestTargets $targets;
}
