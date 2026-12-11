<?php

declare(strict_types=1);

namespace DeepLSDK\Enums\Status;

/**
 * Availability status of this feature for this language.
 *
 * Used by:
 * - V3.Languages.Get.ResponseItem.FeaturesValue.Status
 * - V3.Languages.Get.ResponseItem.Status
 */
enum FeaturesValueEnum: string
{
    case Beta = 'beta';
    case EarlyAccess = 'early_access';
    case Stable = 'stable';
}
