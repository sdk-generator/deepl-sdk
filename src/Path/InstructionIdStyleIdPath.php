<?php
declare(strict_types=1);

namespace DeepLSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class InstructionIdStyleIdPath extends UriParams
{
    #[Required]
    public string $instruction_id;

    #[Required]
    public string $style_id;
}
