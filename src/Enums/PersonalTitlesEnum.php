<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Personal Titles
 *
 * Used by:
 * - ConfiguredRules.Spelling_and_grammar.Personal_titles
 */
enum PersonalTitlesEnum: string
{
    case Abbreviate = 'abbreviate';
    case DoNotAbbreviate = 'do_not_abbreviate';
}
