<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Mathematical Expression Spacing
 *
 * Used by:
 * - ConfiguredRules.Numbers.Mathematical_expression_spacing
 */
enum MathematicalExpressionSpacingEnum: string
{
    case UseSpaceBetweenElementsOfMathematicalExpressionOrEquation = 'use_space_between_elements_of_mathematical_expression_or_equation';
}
