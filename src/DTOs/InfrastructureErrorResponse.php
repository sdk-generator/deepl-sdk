<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\DTOs\InfrastructureErrorResponse\Error;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class InfrastructureErrorResponse extends DTO
{
    #[Required]
    public Error $error;
}
