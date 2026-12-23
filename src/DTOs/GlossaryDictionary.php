<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\Enums\{GlossaryEntriesFormat, GlossarySourceLanguage, MultilingualGlossaryTargetLanguage};
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class GlossaryDictionary extends DTO
{
    public string $entries;

    public GlossaryEntriesFormat $entries_format;

    #[ResponseOnly]
    public int $entry_count;

    public GlossarySourceLanguage $source_lang;

    public MultilingualGlossaryTargetLanguage $target_lang;
}
