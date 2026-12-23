<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \DeepLSDK\Collections\ListGlossaryLanguagesResponse200SupportedLanguages;
use \SDKRuntime\Models\DTO;

final class ListGlossaryLanguagesResponse200 extends DTO
{
    public ListGlossaryLanguagesResponse200SupportedLanguages $supported_languages;
}
