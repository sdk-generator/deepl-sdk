<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\ConfiguredRules;

use \DeepLSDK\Enums\ConfiguredRules\{
    NumbersApproximateNumbers, NumbersCurrencyFormat, NumbersDecimalNumbersLessThanOne, NumbersDecimalSeparator,
    NumbersDimensionsSeparator, NumbersEquationFormulaReference, NumbersKanjiNumbers, NumbersLargeNumberFormat,
    NumbersLargeSumsOfMoney, NumbersLargeSumsOfMoneyFormat, NumbersListOfMeasurementsWithUnits,
    NumbersMathematicalExpressionSpacing, NumbersNumberFormat, NumbersNumberSeparator, NumbersNumbersOf5DigitsOrMore,
    NumbersNumbersUpTo4Digits, NumbersPercentageFormat, NumbersReferenceToSymbol, NumbersSpellingOutUnits,
    NumbersTemperatureFormat, NumbersThousandsSeparator, NumbersUnitsOfMeasureSpacing, NumbersUseOfHiraganaAndKanji,
    NumbersWritingNumbers, NumbersZeroFormat
};
use \SDKRuntime\Models\DTO;

final class Numbers extends DTO
{
    public NumbersApproximateNumbers $approximate_numbers;

    public NumbersCurrencyFormat $currency_format;

    public NumbersDecimalNumbersLessThanOne $decimal_numbers_less_than_one;

    public NumbersDecimalSeparator $decimal_separator;

    public NumbersDimensionsSeparator $dimensions_separator;

    public NumbersEquationFormulaReference $equation_formula_reference;

    public NumbersKanjiNumbers $kanji_numbers;

    public NumbersLargeNumberFormat $large_number_format;

    public NumbersLargeSumsOfMoney $large_sums_of_money;

    public NumbersLargeSumsOfMoneyFormat $large_sums_of_money_format;

    public NumbersListOfMeasurementsWithUnits $list_of_measurements_with_units;

    public NumbersMathematicalExpressionSpacing $mathematical_expression_spacing;

    public NumbersNumberFormat $number_format;

    public NumbersNumberSeparator $number_separator;

    public NumbersNumbersOf5DigitsOrMore $numbers_of_5_digits_or_more;

    public NumbersNumbersUpTo4Digits $numbers_up_to_4_digits;

    public NumbersPercentageFormat $percentage_format;

    public NumbersReferenceToSymbol $reference_to_symbol;

    public NumbersSpellingOutUnits $spelling_out_units;

    public NumbersTemperatureFormat $temperature_format;

    public NumbersThousandsSeparator $thousands_separator;

    public NumbersUnitsOfMeasureSpacing $units_of_measure_spacing;

    public NumbersUseOfHiraganaAndKanji $use_of_hiragana_and_kanji;

    public NumbersWritingNumbers $writing_numbers;

    public NumbersZeroFormat $zero_format;
}
