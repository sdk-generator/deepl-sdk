<?php
declare(strict_types=1);

namespace DeepLSDK\Headers;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class CreateTranslationMemoryImportResponse202Headers extends Headers
{
    #[Wire('X-Trace-ID')]
    public string $XTraceID;
}
