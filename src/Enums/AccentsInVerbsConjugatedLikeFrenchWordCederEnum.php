<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Accents In Verbs Conjugated Like French Word Céder
 *
 * Used by:
 * - ConfiguredRules.Spelling_and_grammar.Accents_in_verbs_conjugated_like_french_word_ceder
 * - ConfiguredRules.Spelling_and_grammar.Accents_with_subject_verb_inversion
 */
enum AccentsInVerbsConjugatedLikeFrenchWordCederEnum: string
{
    case UseAcuteAccent = 'use_acute_accent';
    case UseGraveAccent = 'use_grave_accent';
}
