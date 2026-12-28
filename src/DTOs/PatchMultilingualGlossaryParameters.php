<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\Collections\GlossaryDictionaryArray;
use \SDKRuntime\Models\DTO;

final class PatchMultilingualGlossaryParameters extends DTO
{
    public GlossaryDictionaryArray $dictionaries;

    public string $name;
}
