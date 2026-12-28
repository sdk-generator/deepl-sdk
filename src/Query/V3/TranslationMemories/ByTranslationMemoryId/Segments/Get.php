<?php
declare(strict_types=1);

namespace DeepLSDK\Query\V3\TranslationMemories\ByTranslationMemoryId\Segments;

use \SDKRuntime\Attributes\{Length, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public bool $filter_case_sensitive;

    #[Length(min: 2)]
    public string $filter_text;

    public string $page_cursor;

    #[Range(min: 1, max: 100)]
    public int $page_size;
}
