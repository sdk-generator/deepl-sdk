<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Simple Words And Sentences
 *
 * Used by:
 * - ConfiguredRules.Style_and_tone.Simple_words_and_sentences
 */
enum SimpleWordsAndSentencesEnum: string
{
    case UseSimpleWordsAndSentencesAvoidHardToTranslateWordsAndFiguresOfSpeech = 'use_simple_words_and_sentences_avoid_hard_to_translate_words_and_figures_of_speech';
}
