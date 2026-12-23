<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \DeepLSDK\Enums\{GlossaryEntriesFormat, GlossarySourceLanguage};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateGlossaryParameters extends DTO
{
    #[Required]
    public string $entries;

    #[Required]
    public GlossaryEntriesFormat $entries_format;

    #[Required]
    public string $name;

    #[Required]
    public GlossarySourceLanguage $source_lang;

    #[Required]
    public GlossarySourceLanguage $target_lang;
}
