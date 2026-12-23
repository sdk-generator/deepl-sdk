<?php
declare(strict_types=1);

namespace DeepLSDK\Headers;

use \SDKRuntime\Request\Headers;

final class AcceptHeaders extends Headers
{
    public string $Accept;
}
