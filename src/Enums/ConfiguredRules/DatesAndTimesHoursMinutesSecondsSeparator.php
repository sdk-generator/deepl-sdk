<?php
declare(strict_types=1);

namespace DeepLSDK\Enums\ConfiguredRules;

enum DatesAndTimesHoursMinutesSecondsSeparator: string
{
    case UseColon = 'use_colon';
    case UsePeriod = 'use_period';
}
