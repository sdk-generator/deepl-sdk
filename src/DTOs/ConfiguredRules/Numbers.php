<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\ConfiguredRules;

use \DeepLSDK\Enums\{
    ApproximateNumbers, CurrencyFormat, DecimalNumbersLessThanOne, DecimalSeparator, DimensionsSeparator,
    EquationFormulaReference, KanjiNumbers, LargeNumberFormat, LargeSumsOfMoney, LargeSumsOfMoneyFormat,
    ListOfMeasurementsWithUnits, MathematicalExpressionSpacing, NumberFormat, NumberSeparator, NumbersOf5DigitsOrMore,
    NumbersUpTo4Digits, PercentageFormat, ReferenceToSymbol, SpellingOutUnits, TemperatureFormat, ThousandsSeparator,
    UnitsOfMeasureSpacing, UseOfHiraganaAndKanji, WritingNumbers, ZeroFormat
};
use \SDKRuntime\Models\DTO;

final class Numbers extends DTO
{
    public ApproximateNumbers $approximate_numbers;

    public CurrencyFormat $currency_format;

    public DecimalNumbersLessThanOne $decimal_numbers_less_than_one;

    public DecimalSeparator $decimal_separator;

    public DimensionsSeparator $dimensions_separator;

    public EquationFormulaReference $equation_formula_reference;

    public KanjiNumbers $kanji_numbers;

    public LargeNumberFormat $large_number_format;

    public LargeSumsOfMoney $large_sums_of_money;

    public LargeSumsOfMoneyFormat $large_sums_of_money_format;

    public ListOfMeasurementsWithUnits $list_of_measurements_with_units;

    public MathematicalExpressionSpacing $mathematical_expression_spacing;

    public NumberFormat $number_format;

    public NumberSeparator $number_separator;

    public NumbersOf5DigitsOrMore $numbers_of_5_digits_or_more;

    public NumbersUpTo4Digits $numbers_up_to_4_digits;

    public PercentageFormat $percentage_format;

    public ReferenceToSymbol $reference_to_symbol;

    public SpellingOutUnits $spelling_out_units;

    public TemperatureFormat $temperature_format;

    public ThousandsSeparator $thousands_separator;

    public UnitsOfMeasureSpacing $units_of_measure_spacing;

    public UseOfHiraganaAndKanji $use_of_hiragana_and_kanji;

    public WritingNumbers $writing_numbers;

    public ZeroFormat $zero_format;
}
