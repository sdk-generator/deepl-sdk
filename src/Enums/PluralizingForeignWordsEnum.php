<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Pluralizing Foreign Words
 *
 * Used by:
 * - ConfiguredRules.Spelling_and_grammar.Pluralizing_foreign_words
 */
enum PluralizingForeignWordsEnum: string
{
    case UseFrenchSpellingRules = 'use_french_spelling_rules';
    case UseOriginalLanguageSpelling = 'use_original_language_spelling';
}
