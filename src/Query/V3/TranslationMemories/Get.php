<?php
declare(strict_types=1);

namespace DeepLSDK\Query\V3\TranslationMemories;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public int $page;

    #[Range(min: 1, max: 100)]
    public int $page_size;
}
