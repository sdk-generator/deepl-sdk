<?php

declare(strict_types=1);

namespace DeepLSDK\Enums\Type;

/**
 * Used by:
 * - V2.Languages.Get.Query.Type
 */
enum V2LanguagesEnum: string
{
    case Source = 'source';
    case Target = 'target';
}
