<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Addressing The Reader
 *
 * Used by:
 * - ConfiguredRules.Style_and_tone.Addressing_the_reader
 */
enum AddressingTheReaderEnum: string
{
    case UseFormalFrenchWordVous = 'use_formal_french_word_vous';
    case UseFormalItalianWordLei = 'use_formal_italian_word_lei';
    case UseInformalFrenchWordTu = 'use_informal_french_word_tu';
    case UseInformalItalianWordTu = 'use_informal_italian_word_tu';
}
