<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class KeyAndDayUsageItem extends DTO
{
    public string $api_key;

    public string $api_key_label;

    public UsageBreakdown $usage;

    public string $usage_date;
}
