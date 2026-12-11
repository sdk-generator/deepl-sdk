<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Latin Abbreviations
 *
 * Used by:
 * - ConfiguredRules.Spelling_and_grammar.Latin_abbreviations
 */
enum LatinAbbreviationsEnum: string
{
    case DoNotUseLatinAbbreviations = 'do_not_use_latin_abbreviations';
}
