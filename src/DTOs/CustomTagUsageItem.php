<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class CustomTagUsageItem extends DTO
{
    public CustomTagBreakdown $breakdown;

    public string $custom_tag;

    public string $usage_date;
}
