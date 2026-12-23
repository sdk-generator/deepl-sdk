<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTO\KeyAndDayUsageItem;
use \TypedArray\TypedCollection;

final class AdminUsageReportDataKeyAndDayUsages extends TypedCollection
{
    protected KeyAndDayUsageItem $type;
}
