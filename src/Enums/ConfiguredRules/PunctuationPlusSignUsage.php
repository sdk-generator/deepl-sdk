<?php
declare(strict_types=1);

namespace DeepLSDK\Enums\ConfiguredRules;

enum PunctuationPlusSignUsage: string
{
    case DoNotUsePlusSignToSymbolizeEnglishWordAndUnlessItIsPartOfAProperNoun = 'do_not_use_plus_sign_to_symbolize_english_word_and_unless_it_is_part_of_a_proper_noun';
}
