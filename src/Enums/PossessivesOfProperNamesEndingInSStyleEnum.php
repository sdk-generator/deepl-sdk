<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Possessives Of Proper Names Ending In S Style
 *
 * Used by:
 * - ConfiguredRules.Punctuation.Possessives_of_proper_names_ending_in_s_style
 */
enum PossessivesOfProperNamesEndingInSStyleEnum: string
{
    case AddApostropheOnly = 'add_apostrophe_only';
    case AddApostropheS = 'add_apostrophe_s';
}
