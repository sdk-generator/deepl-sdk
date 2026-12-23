<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \DeepLSDK\Collections\GetTranslationMemorySegmentsResponse200Segments;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetTranslationMemorySegmentsResponse200 extends DTO
{
    public string $next_page_cursor;

    #[Required]
    public int $segment_count;

    #[Required]
    public GetTranslationMemorySegmentsResponse200Segments $segments;
}
