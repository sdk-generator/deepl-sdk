<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Informal Address Pronouns
 *
 * Used by:
 * - ConfiguredRules.Spelling_and_grammar.Informal_address_pronouns
 */
enum InformalAddressPronounsEnum: string
{
    case CapitalizeInformalAddressPronouns = 'capitalize_informal_address_pronouns';
    case DoNotCapitalizeInformalAddressPronouns = 'do_not_capitalize_informal_address_pronouns';
}
