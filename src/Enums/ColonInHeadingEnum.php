<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Colon In Heading
 *
 * Used by:
 * - ConfiguredRules.Punctuation.Colon_in_heading
 */
enum ColonInHeadingEnum: string
{
    case UseSpaceAfterColonNotBefore = 'use_space_after_colon_not_before';
}
