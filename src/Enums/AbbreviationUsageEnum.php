<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Abbreviation Usage
 *
 * Used by:
 * - ConfiguredRules.Spelling_and_grammar.Abbreviation_usage
 */
enum AbbreviationUsageEnum: string
{
    case DoNotUseAbbreviations = 'do_not_use_abbreviations';
    case DoNotUseAbbreviationsUnlessNecessary = 'do_not_use_abbreviations_unless_necessary';
    case UseAbbreviations = 'use_abbreviations';
    case UseAbbreviationsAsNeeded = 'use_abbreviations_as_needed';
}
