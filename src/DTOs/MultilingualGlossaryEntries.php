<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\Enums\{GlossaryEntriesFormat, GlossarySourceLanguage, MultilingualGlossaryTargetLanguage};
use \SDKRuntime\Models\DTO;

final class MultilingualGlossaryEntries extends DTO
{
    public string $entries;

    public GlossaryEntriesFormat $entries_format;

    public GlossarySourceLanguage $source_lang;

    public MultilingualGlossaryTargetLanguage $target_lang;
}
