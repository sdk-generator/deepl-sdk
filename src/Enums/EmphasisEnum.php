<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Emphasis
 *
 * Used by:
 * - ConfiguredRules.Punctuation.Emphasis
 * - ConfiguredRules.Punctuation.Japanese_reference_materials
 */
enum EmphasisEnum: string
{
    case UseDoubleCornerBrackets = 'use_double_corner_brackets';
}
