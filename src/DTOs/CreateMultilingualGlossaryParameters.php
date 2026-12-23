<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\Collections\CreateMultilingualGlossaryParametersDictionaries;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateMultilingualGlossaryParameters extends DTO
{
    #[Required]
    public CreateMultilingualGlossaryParametersDictionaries $dictionaries;

    #[Required]
    public string $name;
}
