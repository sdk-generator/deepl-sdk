<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Special Characters
 *
 * Used by:
 * - ConfiguredRules.Spelling_and_grammar.Special_characters
 */
enum SpecialCharactersEnum: string
{
    case NeverUseSymbols = 'never_use_symbols';
}
