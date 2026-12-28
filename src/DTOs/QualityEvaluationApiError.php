<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class QualityEvaluationApiError extends DTO
{
    #[Required]
    public string $message;
}
