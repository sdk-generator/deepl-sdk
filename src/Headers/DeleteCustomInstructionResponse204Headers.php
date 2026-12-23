<?php
declare(strict_types=1);

namespace DeepLSDK\Headers;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class DeleteCustomInstructionResponse204Headers extends Headers
{
    #[Wire('X-Trace-ID')]
    public string $XTraceID;
}
