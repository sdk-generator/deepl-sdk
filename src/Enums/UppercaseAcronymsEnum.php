<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Uppercase Acronyms
 *
 * Used by:
 * - ConfiguredRules.Punctuation.Uppercase_acronyms
 */
enum UppercaseAcronymsEnum: string
{
    case DoNotUseSpaces = 'do_not_use_spaces';
    case UseSpaces = 'use_spaces';
}
