<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\DTOs\QualityEvaluationFailed\Error;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class QualityEvaluationFailed extends DTO
{
    #[Required]
    public Error $error;

    #[Required]
    public string $job_id;

    #[Wire('status')]
    public const string STATUS = 'error';
}
