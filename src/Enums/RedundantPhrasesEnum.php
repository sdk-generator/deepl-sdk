<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Redundant Phrases
 *
 * Used by:
 * - ConfiguredRules.Style_and_tone.Redundant_phrases
 */
enum RedundantPhrasesEnum: string
{
    case AvoidRelativizingAndRedundantPhrases = 'avoid_relativizing_and_redundant_phrases';
    case DoNotUseRedundantPhrases = 'do_not_use_redundant_phrases';
}
