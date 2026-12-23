<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ApiKey extends DTO
{
    public string $creation_time;

    public string $deactivated_time;

    public bool $is_deactivated;

    public string $key_id;

    public string $label;

    public ApiKeyUsageLimits $usage_limits;
}
