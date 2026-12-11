<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Conjunctions
 *
 * Used by:
 * - ConfiguredRules.Spelling_and_grammar.Conjunctions
 */
enum ConjunctionsEnum: string
{
    case NeverStartSentenceWithCoordinatingConjunction = 'never_start_sentence_with_coordinating_conjunction';
}
