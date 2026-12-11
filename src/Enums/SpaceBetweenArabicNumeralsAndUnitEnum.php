<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Space Between Arabic Numerals And Unit
 *
 * Used by:
 * - ConfiguredRules.Formatting.Space_between_arabic_numerals_and_unit
 * - ConfiguredRules.Formatting.Space_between_chinese_and_english
 * - ConfiguredRules.Formatting.Space_between_chinese_characters_and_arabic_numerals
 * - ConfiguredRules.Punctuation.Exclamation_marks
 * - ConfiguredRules.Punctuation.Periods_in_uppercase_initialisms_and_acronyms
 * - ConfiguredRules.Style_and_tone.Idioms_colloquialisms_and_culture_specific_references
 */
enum SpaceBetweenArabicNumeralsAndUnitEnum: string
{
    case DoNotUse = 'do_not_use';
}
