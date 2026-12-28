<?php
declare(strict_types=1);

namespace DeepLSDK\Headers\V2\Translate;

use \SDKRuntime\Attributes\{Length, Wire};
use \SDKRuntime\Request\Headers;

final class Post extends Headers
{
    #[Wire('X-DeepL-Reporting-Tag'), Length(max: 100)]
    public string $XDeepLReportingTag;
}
