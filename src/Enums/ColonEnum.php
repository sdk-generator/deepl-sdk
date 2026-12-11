<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Colon
 *
 * Used by:
 * - ConfiguredRules.Punctuation.Colon
 */
enum ColonEnum: string
{
    case UseFullWidthColon = 'use_full_width_colon';
    case UseHalfWidthColon = 'use_half_width_colon';
}
