<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class QualityEvaluationFailedError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;
}
