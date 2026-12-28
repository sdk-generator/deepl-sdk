<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V3\TranslationMemories\Get;

use \DeepLSDK\Collections\TranslationMemoryArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $total_count;

    public TranslationMemoryArray $translation_memories;
}
