<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class QualityEvaluationProcessing extends DTO
{
    #[Required]
    public string $job_id;

    #[Wire('status')]
    public const string STATUS = 'processing';
}
