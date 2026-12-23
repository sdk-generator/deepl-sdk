<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomInstruction extends DTO
{
    #[Required]
    public string $id;

    #[Required]
    public string $label;

    #[Required]
    public string $prompt;

    public string $source_language;
}
