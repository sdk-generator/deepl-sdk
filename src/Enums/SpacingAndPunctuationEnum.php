<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Spacing And Punctuation
 *
 * Used by:
 * - ConfiguredRules.Punctuation.Spacing_and_punctuation
 */
enum SpacingAndPunctuationEnum: string
{
    case DoNotUseSpace = 'do_not_use_space';
    case UseRegularSpace = 'use_regular_space';
}
