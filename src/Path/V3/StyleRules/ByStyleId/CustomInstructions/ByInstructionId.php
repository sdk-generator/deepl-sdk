<?php
declare(strict_types=1);

namespace DeepLSDK\Path\V3\StyleRules\ByStyleId\CustomInstructions;

use \SDKRuntime\Request\UriParams;

final class ByInstructionId extends UriParams
{
    public string $instruction_id;

    public string $style_id;
}
