<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Disable the automatic detection of XML structure by setting the `outline_detection` parameter
 * to `false` and selecting the tags that should be considered structure tags. This will split sentences
 * using the `splitting_tags` parameter.
 *
 * Used by:
 * - OutlineDetectionOptionStr
 * - PreserveFormattingOptionStr
 */
enum OutlineDetectionOptionStrEnum: string
{
    case Value0 = '0';
    case Value1 = '1';
}
