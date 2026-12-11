<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Units Of Measure Spacing
 *
 * Used by:
 * - ConfiguredRules.Numbers.Units_of_measure_spacing
 */
enum UnitsOfMeasureSpacingEnum: string
{
    case DoNotUseSpaceBetweenNumeralAndUnitOfMeasure = 'do_not_use_space_between_numeral_and_unit_of_measure';
    case UseSpaceBetweenNumeralAndUnitOfMeasure = 'use_space_between_numeral_and_unit_of_measure';
}
