<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \SDKRuntime\Models\DTO;

final class JobUsage extends DTO
{
    public int $storage_used;
}
