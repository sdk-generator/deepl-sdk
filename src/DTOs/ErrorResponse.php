<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ErrorResponse extends DTO
{
    public string $code;

    #[Required]
    public string $message;
}
