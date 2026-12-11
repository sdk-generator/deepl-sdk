<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Established Loanwords
 *
 * Used by:
 * - ConfiguredRules.Spelling_and_grammar.Established_loanwords
 */
enum EstablishedLoanwordsEnum: string
{
    case UseAsIs = 'use_as_is';
    case UseNativeOrSinoKoreanEquivalents = 'use_native_or_sino_korean_equivalents';
}
