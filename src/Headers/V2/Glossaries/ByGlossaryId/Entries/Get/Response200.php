<?php
declare(strict_types=1);

namespace DeepLSDK\Headers\V2\Glossaries\ByGlossaryId\Entries\Get;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Response200 extends Headers
{
    #[Wire('X-Trace-ID')]
    public string $XTraceID;
}
