<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Compound Nouns
 *
 * Used by:
 * - ConfiguredRules.Spelling_and_grammar.Compound_nouns
 */
enum CompoundNounsEnum: string
{
    case WriteAsOneWord = 'write_as_one_word';
    case WriteWithHyphen = 'write_with_hyphen';
}
