<?php
declare(strict_types=1);

namespace DeepLSDK\Headers;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class PollQualityEvaluationResponse202Headers extends Headers
{
    #[Wire('Retry-After')]
    public int $RetryAfter;
}
