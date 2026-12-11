<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Complete Sentences
 *
 * Used by:
 * - ConfiguredRules.Spelling_and_grammar.Complete_sentences
 */
enum CompleteSentencesEnum: string
{
    case AlwaysWriteCompleteSentences = 'always_write_complete_sentences';
}
