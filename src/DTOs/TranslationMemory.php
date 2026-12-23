<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\Collections\TranslationMemoryTargetLanguages;
use \DeepLSDK\Enums\TranslationMemorySourceLanguage;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TranslationMemory extends DTO
{
    public string $creation_time;

    #[Required]
    public string $name;

    #[Required]
    public int $segment_count;

    #[Required]
    public TranslationMemorySourceLanguage $source_language;

    #[Required]
    public TranslationMemoryTargetLanguages $target_languages;

    #[Required]
    public string $translation_memory_id;

    public string $updated_time;
}
