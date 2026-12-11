<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Eszett
 *
 * Used by:
 * - ConfiguredRules.Spelling_and_grammar.Eszett
 */
enum EszettEnum: string
{
    case ReplaceEszettWithSs = 'replace_eszett_with_ss';
}
