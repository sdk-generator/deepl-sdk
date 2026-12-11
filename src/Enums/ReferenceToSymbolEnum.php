<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Reference To Symbol
 *
 * Used by:
 * - ConfiguredRules.Numbers.Reference_to_symbol
 */
enum ReferenceToSymbolEnum: string
{
    case SpellOutSymbolNameFollowedBySymbolInParentheses = 'spell_out_symbol_name_followed_by_symbol_in_parentheses';
}
