<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Kanji Numbers
 *
 * Used by:
 * - ConfiguredRules.Numbers.Kanji_numbers
 */
enum KanjiNumbersEnum: string
{
    case UseKanjiNumbersForNumbersInPhrasesAndCountingMethodBasedOnNativeJapaneseReadings = 'use_kanji_numbers_for_numbers_in_phrases_and_counting_method_based_on_native_japanese_readings';
}
