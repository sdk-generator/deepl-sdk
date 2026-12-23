<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ListGlossaryLanguagesResponse200SupportedLanguagesItem extends DTO
{
    #[Required]
    public string $source_lang;

    #[Required]
    public string $target_lang;
}
