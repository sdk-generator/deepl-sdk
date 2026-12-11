<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Double Negatives
 *
 * Used by:
 * - ConfiguredRules.Style_and_tone.Double_negatives
 */
enum DoubleNegativesEnum: string
{
    case DoNotUseDoubleNegatives = 'do_not_use_double_negatives';
    case UseDoubleNegatives = 'use_double_negatives';
}
