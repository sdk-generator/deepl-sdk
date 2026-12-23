<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class QualityEvaluationSpan extends DTO
{
    #[Required]
    public int $end;

    #[Required]
    public int $start;
}
