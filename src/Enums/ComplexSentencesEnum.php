<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Complex Sentences
 *
 * Used by:
 * - ConfiguredRules.Style_and_tone.Complex_sentences
 */
enum ComplexSentencesEnum: string
{
    case AvoidUnnecessarilyComplexSentences = 'avoid_unnecessarily_complex_sentences';
}
