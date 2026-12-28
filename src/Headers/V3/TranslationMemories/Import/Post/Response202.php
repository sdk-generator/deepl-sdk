<?php
declare(strict_types=1);

namespace DeepLSDK\Headers\V3\TranslationMemories\Import\Post;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Response202 extends Headers
{
    #[Wire('X-Trace-ID')]
    public string $XTraceID;
}
