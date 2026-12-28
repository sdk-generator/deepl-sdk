<?php
declare(strict_types=1);

namespace DeepLSDK\Headers\V1\QualityEvaluations\ByJobId\Get;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Response202 extends Headers
{
    #[Wire('Retry-After')]
    public int $RetryAfter;
}
