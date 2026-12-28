<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V2\GlossaryLanguagePairs\Get;

use \DeepLSDK\Collections\V2\GlossaryLanguagePairs\Get\Response200\SupportedLanguages;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public SupportedLanguages $supported_languages;
}
