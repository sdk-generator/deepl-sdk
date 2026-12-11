<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Apostrophe
 *
 * Used by:
 * - ConfiguredRules.Punctuation.Apostrophe
 */
enum ApostropheEnum: string
{
    case UseCurlyApostrophes = 'use_curly_apostrophes';
    case UseStraightApostrophes = 'use_straight_apostrophes';
}
