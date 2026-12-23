<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\Collections\QualityEvaluationDoneSegments;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class QualityEvaluationDone extends DTO
{
    #[Required]
    public string $job_id;

    #[Required]
    public QualityEvaluationDoneSegments $segments;

    #[Wire('status')]
    public const string STATUS = 'done';
}
