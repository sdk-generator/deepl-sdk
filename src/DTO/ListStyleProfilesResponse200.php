<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \DeepLSDK\Collections\ListStyleProfilesResponse200StyleProfiles;
use \SDKRuntime\Models\DTO;

final class ListStyleProfilesResponse200 extends DTO
{
    public ListStyleProfilesResponse200StyleProfiles $style_profiles;

    public int $total_count;
}
