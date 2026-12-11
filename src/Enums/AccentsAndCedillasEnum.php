<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Accents And Cedillas
 *
 * Used by:
 * - ConfiguredRules.Spelling_and_grammar.Accents_and_cedillas
 */
enum AccentsAndCedillasEnum: string
{
    case DoNotUseOnCapitalLetters = 'do_not_use_on_capital_letters';
    case NeverUse = 'never_use';
    case UseEvenOnCapitalLetters = 'use_even_on_capital_letters';
}
