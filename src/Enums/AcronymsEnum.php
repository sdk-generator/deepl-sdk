<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Acronyms
 *
 * Used by:
 * - ConfiguredRules.Punctuation.Acronyms
 */
enum AcronymsEnum: string
{
    case DoNotUsePeriods = 'do_not_use_periods';
}
