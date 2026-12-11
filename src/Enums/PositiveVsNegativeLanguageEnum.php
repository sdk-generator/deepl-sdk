<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Positive Vs Negative Language
 *
 * Used by:
 * - ConfiguredRules.Style_and_tone.Positive_vs_negative_language
 */
enum PositiveVsNegativeLanguageEnum: string
{
    case UsePositiveLanguage = 'use_positive_language';
}
