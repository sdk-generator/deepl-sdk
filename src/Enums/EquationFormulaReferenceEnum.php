<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Equation Formula Reference
 *
 * Used by:
 * - ConfiguredRules.Numbers.Equation_formula_reference
 */
enum EquationFormulaReferenceEnum: string
{
    case AlwaysUseArabicNumeralsToNumberEquationsOrFormulasReferencedInText = 'always_use_arabic_numerals_to_number_equations_or_formulas_referenced_in_text';
}
