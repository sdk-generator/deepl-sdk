<?php
declare(strict_types=1);

namespace DeepLSDK\Headers;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class AdminGetAnalyticsResponse200Headers extends Headers
{
    #[Wire('X-Trace-ID')]
    public string $XTraceID;
}
