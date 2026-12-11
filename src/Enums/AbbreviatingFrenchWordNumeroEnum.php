<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Abbreviating French Word Numero
 *
 * Used by:
 * - ConfiguredRules.Spelling_and_grammar.Abbreviating_french_word_numero
 */
enum AbbreviatingFrenchWordNumeroEnum: string
{
    case AbbreviateAsNThenDegreeSymbol = 'abbreviate_as_n_then_degree_symbol';
    case AbbreviateAsNThenOInSuperscript = 'abbreviate_as_n_then_o_in_superscript';
    case AbbreviateAsNo = 'abbreviate_as_no';
}
