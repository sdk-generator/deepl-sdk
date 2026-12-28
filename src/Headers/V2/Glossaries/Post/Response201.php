<?php
declare(strict_types=1);

namespace DeepLSDK\Headers\V2\Glossaries\Post;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Response201 extends Headers
{
    #[Wire('X-Trace-ID')]
    public string $XTraceID;
}
