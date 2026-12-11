<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Sentence Break Indicator
 *
 * Used by:
 * - ConfiguredRules.Punctuation.Sentence_break_indicator
 */
enum SentenceBreakIndicatorEnum: string
{
    case UseEmDashWithSpaceOnEitherSide = 'use_em_dash_with_space_on_either_side';
    case UseEmDashWithoutSpaceOnEitherSide = 'use_em_dash_without_space_on_either_side';
    case UseEnDashWithSpaceOnEitherSide = 'use_en_dash_with_space_on_either_side';
}
