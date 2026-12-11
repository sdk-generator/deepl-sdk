<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Spanish Word Solo
 *
 * Used by:
 * - ConfiguredRules.Spelling_and_grammar.Spanish_word_solo
 */
enum SpanishWordSoloEnum: string
{
    case NeverUseAcuteAccent = 'never_use_acute_accent';
    case UseAcuteAccentWhenUsedAsAdverb = 'use_acute_accent_when_used_as_adverb';
}
