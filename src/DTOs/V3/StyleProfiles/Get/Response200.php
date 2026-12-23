<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V3\StyleProfiles\Get;

use \DeepLSDK\Collections\ListStyleProfilesResponse200StyleProfiles;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public ListStyleProfilesResponse200StyleProfiles $style_profiles;

    public int $total_count;
}
