<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class InfrastructureErrorResponse extends DTO
{
    #[Required]
    public InfrastructureErrorResponseError $error;
}
