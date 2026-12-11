<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Past Participle Of French Word Laisser Followed By Infinitive
 *
 * Used by:
 * - ConfiguredRules.Spelling_and_grammar.Past_participle_of_french_word_laisser_followed_by_infinitive
 */
enum PastParticipleOfFrenchWordLaisserFollowedByInfinitiveEnum: string
{
    case MakeFrenchWordLaisserAgreeWithDirectObjectComplementIfItAppearsBeforeVerb = 'make_french_word_laisser_agree_with_direct_object_complement_if_it_appears_before_verb';
    case UseInvariableFormFrenchWordLaisse = 'use_invariable_form_french_word_laissé';
}
