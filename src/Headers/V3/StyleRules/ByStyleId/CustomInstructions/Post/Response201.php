<?php
declare(strict_types=1);

namespace DeepLSDK\Headers\V3\StyleRules\ByStyleId\CustomInstructions\Post;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Response201 extends Headers
{
    #[Wire('X-Trace-ID')]
    public string $XTraceID;
}
