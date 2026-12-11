<?php

declare(strict_types=1);

namespace DeepLSDK\Enums\Abbreviations;

/**
 * Formatting options for Abbreviations
 *
 * Used by:
 * - ConfiguredRules.Style_and_tone.Abbreviations
 */
enum AndToneEnum: string
{
    case AvoidAbbreviationsAndSymbolsThatCanBeSpelledOutEasily = 'avoid_abbreviations_and_symbols_that_can_be_spelled_out_easily';
    case UseAbbreviationsAndSymbols = 'use_abbreviations_and_symbols';
}
