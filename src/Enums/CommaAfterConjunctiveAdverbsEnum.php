<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Comma After Conjunctive Adverbs
 *
 * Used by:
 * - ConfiguredRules.Punctuation.Comma_after_conjunctive_adverbs
 * - ConfiguredRules.Punctuation.Comma_after_i_e_and_e_g
 * - ConfiguredRules.Punctuation.Comma_after_short_introductory_phrase
 * - ConfiguredRules.Punctuation.Periods_in_academic_degrees
 * - ConfiguredRules.Punctuation.Periods_in_direct_quotes
 */
enum CommaAfterConjunctiveAdverbsEnum: string
{
    case DoNotUse = 'do_not_use';
    case Use_ = 'use';
}
