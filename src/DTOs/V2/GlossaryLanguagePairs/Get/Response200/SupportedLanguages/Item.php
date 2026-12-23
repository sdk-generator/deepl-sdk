<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V2\GlossaryLanguagePairs\Get\Response200\SupportedLanguages;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public string $source_lang;

    #[Required]
    public string $target_lang;
}
