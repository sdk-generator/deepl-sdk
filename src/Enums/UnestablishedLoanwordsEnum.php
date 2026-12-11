<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Unestablished Loanwords
 *
 * Used by:
 * - ConfiguredRules.Spelling_and_grammar.Unestablished_loanwords
 */
enum UnestablishedLoanwordsEnum: string
{
    case ParaphraseInKorean = 'paraphrase_in_korean';
    case UseAsIs = 'use_as_is';
    case UseAsIsWithExplanationInParentheses = 'use_as_is_with_explanation_in_parentheses';
}
