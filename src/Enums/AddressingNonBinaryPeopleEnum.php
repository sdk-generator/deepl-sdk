<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Addressing Non Binary People
 *
 * Used by:
 * - ConfiguredRules.Style_and_tone.Addressing_non_binary_people
 */
enum AddressingNonBinaryPeopleEnum: string
{
    case UseSpanishWordElle = 'use_spanish_word_elle';
    case UseSpanishWordEllx = 'use_spanish_word_ellx';
}
