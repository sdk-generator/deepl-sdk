<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Contractions
 *
 * Used by:
 * - ConfiguredRules.Spelling_and_grammar.Contractions
 */
enum ContractionsEnum: string
{
    case DoNotUseContractions = 'do_not_use_contractions';
    case UseContractions = 'use_contractions';
    case UseContractionsButAvoidNegativeContractions = 'use_contractions_but_avoid_negative_contractions';
}
