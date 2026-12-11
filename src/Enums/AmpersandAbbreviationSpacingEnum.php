<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Ampersand Abbreviation Spacing
 *
 * Used by:
 * - ConfiguredRules.Punctuation.Ampersand_abbreviation_spacing
 */
enum AmpersandAbbreviationSpacingEnum: string
{
    case DoNotUseSpacesBeforeAndAfterAmpersandAsPartOfAbbreviation = 'do_not_use_spaces_before_and_after_ampersand_as_part_of_abbreviation';
    case UseSpacesBeforeAndAfterAmpersandAsPartOfAbbreviation = 'use_spaces_before_and_after_ampersand_as_part_of_abbreviation';
}
