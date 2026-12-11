<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Umlauts
 *
 * Used by:
 * - ConfiguredRules.Spelling_and_grammar.Umlauts
 */
enum UmlautsEnum: string
{
    case ReplaceUmlautsWithAeOeUe = 'replace_umlauts_with_ae_oe_ue';
}
