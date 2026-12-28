<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V3\StyleProfiles\Get;

use \DeepLSDK\Collections\StyleProfileArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public StyleProfileArray $style_profiles;

    public int $total_count;
}
