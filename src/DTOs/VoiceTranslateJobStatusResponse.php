<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\Collections\{VoiceTranslateJobStatusResponseResults, VoiceTranslateJobStatusResponseTargets};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VoiceTranslateJobStatusResponse extends DTO
{
    #[Required]
    public string $created_at;

    #[Required]
    public string $job_id;

    #[Required]
    public string $operation;

    #[Required]
    public VoiceTranslateJobParametersResponse $parameters;

    #[Required]
    public string $product;

    #[Required]
    public VoiceTranslateJobStatusResponseResults $results;

    #[Required]
    public JobSourceFileResponse $source_file;

    #[Required]
    public VoiceTranslateJobStatusResponseTargets $targets;

    #[Required]
    public string $updated_at;

    #[Required]
    public JobUsage $usage;
}
