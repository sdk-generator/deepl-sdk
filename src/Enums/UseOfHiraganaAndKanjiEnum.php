<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Use Of Hiragana And Kanji
 *
 * Used by:
 * - ConfiguredRules.Numbers.Use_of_hiragana_and_kanji
 */
enum UseOfHiraganaAndKanjiEnum: string
{
    case UseHiraganaJapaneseWordKaSuoOrKaYueWhenUsingArabicNumeralsInHorizontalWritingButUseKanjiJapaneseWordGeSuoOrGeYueWhenUsingKanjiNumbers = 'use_hiragana_japanese_word_か所_or_か月_when_using_arabic_numerals_in_horizontal_writing_but_use_kanji_japanese_word_箇所_or_箇月_when_using_kanji_numbers';
}
