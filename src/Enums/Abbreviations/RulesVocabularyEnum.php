<?php

declare(strict_types=1);

namespace DeepLSDK\Enums\Abbreviations;

/**
 * Formatting options for Abbreviations
 *
 * Used by:
 * - ConfiguredRules.Vocabulary.Abbreviations
 */
enum RulesVocabularyEnum: string
{
    case WriteOriginalTermThenAbbreviationAndExplanation = 'write_original_term_then_abbreviation_and_explanation';
}
