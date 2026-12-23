<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\Enums\{EntriesFormat, GlossarySourceLanguage, GlossaryTargetLanguage};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateGlossaryParameters extends DTO
{
    #[Required]
    public string $entries;

    #[Required]
    public EntriesFormat $entries_format;

    #[Required]
    public string $name;

    #[Required]
    public GlossarySourceLanguage $source_lang;

    #[Required]
    public GlossaryTargetLanguage $target_lang;
}
