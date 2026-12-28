<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\Collections\GlossaryDictionaryArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateMultilingualGlossaryParameters extends DTO
{
    #[Required]
    public GlossaryDictionaryArray $dictionaries;

    #[Required]
    public string $name;
}
