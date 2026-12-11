<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Parentheses For Supplementary Information
 *
 * Used by:
 * - ConfiguredRules.Punctuation.Parentheses_for_supplementary_information
 */
enum ParenthesesForSupplementaryInformationEnum: string
{
    case UseParenthesesWithoutSpaceOnEitherSide = 'use_parentheses_without_space_on_either_side';
}
