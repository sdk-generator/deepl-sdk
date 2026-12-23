<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V3\TranslationMemories\ByTranslationMemoryId\Segments\Get;

use \DeepLSDK\Collections\GetTranslationMemorySegmentsResponse200Segments;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public string $next_page_cursor;

    #[Required]
    public int $segment_count;

    #[Required]
    public GetTranslationMemorySegmentsResponse200Segments $segments;
}
