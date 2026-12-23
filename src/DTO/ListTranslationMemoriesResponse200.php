<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \DeepLSDK\Collections\ListTranslationMemoriesResponse200TranslationMemories;
use \SDKRuntime\Models\DTO;

final class ListTranslationMemoriesResponse200 extends DTO
{
    public int $total_count;

    public ListTranslationMemoriesResponse200TranslationMemories $translation_memories;
}
