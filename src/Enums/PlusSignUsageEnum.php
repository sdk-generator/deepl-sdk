<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Plus Sign Usage
 *
 * Used by:
 * - ConfiguredRules.Punctuation.Plus_sign_usage
 */
enum PlusSignUsageEnum: string
{
    case DoNotUsePlusSignToSymbolizeEnglishWordAndUnlessItIsPartOfAProperNoun = 'do_not_use_plus_sign_to_symbolize_english_word_and_unless_it_is_part_of_a_proper_noun';
}
