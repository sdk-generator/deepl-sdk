<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V2\GlossaryLanguagePairs\Get;

use \DeepLSDK\Collections\ListGlossaryLanguagesResponse200SupportedLanguages;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public ListGlossaryLanguagesResponse200SupportedLanguages $supported_languages;
}
