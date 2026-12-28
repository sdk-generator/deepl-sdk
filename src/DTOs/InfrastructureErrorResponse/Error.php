<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\InfrastructureErrorResponse;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Error extends DTO
{
    #[Required]
    public string $message;
}
