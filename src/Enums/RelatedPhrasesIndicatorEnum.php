<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Related Phrases Indicator
 *
 * Used by:
 * - ConfiguredRules.Punctuation.Related_phrases_indicator
 */
enum RelatedPhrasesIndicatorEnum: string
{
    case UseComma = 'use_comma';
    case UseHyphen = 'use_hyphen';
    case UseMiddleDot = 'use_middle_dot';
}
