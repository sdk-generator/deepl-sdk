<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\Enums\{GlossarySourceLanguage, MultilingualGlossaryTargetLanguage};
use \SDKRuntime\Models\DTO;

final class MultilingualGlossaryEntriesInformation extends DTO
{
    public int $entry_count;

    public GlossarySourceLanguage $source_lang;

    public MultilingualGlossaryTargetLanguage $target_lang;
}
