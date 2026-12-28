<?php
declare(strict_types=1);

namespace DeepLSDK\Headers\V2\Admin\Analytics\CustomTags\Get;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Response200 extends Headers
{
    #[Wire('X-Trace-ID')]
    public string $XTraceID;
}
