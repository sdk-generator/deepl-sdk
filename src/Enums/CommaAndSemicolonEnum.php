<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Comma And Semicolon
 *
 * Used by:
 * - ConfiguredRules.Punctuation.Comma_and_semicolon
 */
enum CommaAndSemicolonEnum: string
{
    case UseCommaBetweenClauses = 'use_comma_between_clauses';
    case UseSemicolonBetweenClauses = 'use_semicolon_between_clauses';
}
