<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Large Sums Of Money
 *
 * Used by:
 * - ConfiguredRules.Numbers.Large_sums_of_money
 */
enum LargeSumsOfMoneyEnum: string
{
    case SpellOutItalianWordsMilioneAndMiliardo = 'spell_out_italian_words_milione_and_miliardo';
    case UseItalianWordsMioAndMrdInsteadOfItalianWordsMilioneAndMiliardo = 'use_italian_words_mio_and_mrd_instead_of_italian_words_milione_and_miliardo';
}
