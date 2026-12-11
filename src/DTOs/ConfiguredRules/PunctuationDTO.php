<?php

declare(strict_types=1);

namespace DeepLSDK\DTOs\ConfiguredRules;

final class PunctuationDTO extends \SDKGenerator\Runtime\DTO
{
    /**
     * Formatting options for Abbreviations
     */
    public \DeepLSDK\Enums\Abbreviations\RulesPunctuationEnum $abbreviations;
    /**
     * Formatting options for Acronyms
     */
    public \DeepLSDK\Enums\AcronymsEnum $acronyms;
    /**
     * Formatting options for Ampersand Abbreviation Spacing
     */
    public \DeepLSDK\Enums\AmpersandAbbreviationSpacingEnum $ampersand_abbreviation_spacing;
    /**
     * Formatting options for Ampersand Usage
     */
    public \DeepLSDK\Enums\AmpersandUsageEnum $ampersand_usage;
    /**
     * Formatting options for Apostrophe
     */
    public \DeepLSDK\Enums\ApostropheEnum $apostrophe;
    /**
     * Formatting options for Bracket
     */
    public \DeepLSDK\Enums\BracketEnum $bracket;
    /**
     * Formatting options for Chinese Mixed With English
     */
    public \DeepLSDK\Enums\ChineseMixedWithEnglishEnum $chinese_mixed_with_english;
    /**
     * Formatting options for Colon
     */
    public \DeepLSDK\Enums\ColonEnum $colon;
    /**
     * Formatting options for Colon Between Hours And Minutes Or Chapters And Verses
     */
    public \DeepLSDK\Enums\ColonBetweenHoursAndMinutesOrChaptersAndVersesEnum $colon_between_hours_and_minutes_or_chapters_and_verses;
    /**
     * Formatting options for Colon In Heading
     */
    public \DeepLSDK\Enums\ColonInHeadingEnum $colon_in_heading;
    /**
     * Formatting options for Colon To Replace Versus Or To
     */
    public \DeepLSDK\Enums\ColonBetweenHoursAndMinutesOrChaptersAndVersesEnum $colon_to_replace_versus_or_to;
    /**
     * Formatting options for Comma After Conjunctive Adverbs
     */
    public \DeepLSDK\Enums\CommaAfterConjunctiveAdverbsEnum $comma_after_conjunctive_adverbs;
    /**
     * Formatting options for Comma After I E And E G
     */
    public \DeepLSDK\Enums\CommaAfterConjunctiveAdverbsEnum $comma_after_i_e_and_e_g;
    /**
     * Formatting options for Comma After Short Introductory Phrase
     */
    public \DeepLSDK\Enums\CommaAfterConjunctiveAdverbsEnum $comma_after_short_introductory_phrase;
    /**
     * Formatting options for Comma And Semicolon
     */
    public \DeepLSDK\Enums\CommaAndSemicolonEnum $comma_and_semicolon;
    /**
     * Formatting options for Corner Bracket And Periods
     */
    public \DeepLSDK\Enums\CornerBracketAndPeriodsEnum $corner_bracket_and_periods;
    /**
     * Formatting options for Corner Brackets And Periods
     */
    public \DeepLSDK\Enums\CornerBracketsAndPeriodsEnum $corner_brackets_and_periods;
    /**
     * Formatting options for Dash
     */
    public \DeepLSDK\Enums\DashEnum $dash;
    /**
     * Formatting options for Ellipsis
     */
    public \DeepLSDK\Enums\EllipsisEnum $ellipsis;
    /**
     * Formatting options for Em Dash
     */
    public \DeepLSDK\Enums\EmDashEnum $em_dash;
    /**
     * Formatting options for Emphasis
     */
    public \DeepLSDK\Enums\EmphasisEnum $emphasis;
    /**
     * Formatting options for Exclamation Marks
     */
    public \DeepLSDK\Enums\SpaceBetweenArabicNumeralsAndUnitEnum $exclamation_marks;
    /**
     * Formatting options for Explanatory Note Indicator
     */
    public \DeepLSDK\Enums\ExplanatoryNoteIndicatorEnum $explanatory_note_indicator;
    /**
     * Formatting options for Full Sentence In Round Brackets
     */
    public \DeepLSDK\Enums\FullSentenceInRoundBracketsEnum $full_sentence_in_round_brackets;
    /**
     * Formatting options for Highlighting Specific Expressions
     */
    public \DeepLSDK\Enums\HighlightingSpecificExpressionsEnum $highlighting_specific_expressions;
    /**
     * Formatting options for Japanese Reference Materials
     */
    public \DeepLSDK\Enums\EmphasisEnum $japanese_reference_materials;
    /**
     * Formatting options for Parentheses For Supplementary Information
     */
    public \DeepLSDK\Enums\ParenthesesForSupplementaryInformationEnum $parentheses_for_supplementary_information;
    /**
     * Formatting options for Passage Of Time And Movement Between Locations
     */
    public \DeepLSDK\Enums\EmDashEnum $passage_of_time_and_movement_between_locations;
    /**
     * Formatting options for Periods And Commas
     */
    public \DeepLSDK\Enums\PeriodsAndCommasEnum $periods_and_commas;
    /**
     * Formatting options for Periods In Academic Degrees
     */
    public \DeepLSDK\Enums\CommaAfterConjunctiveAdverbsEnum $periods_in_academic_degrees;
    /**
     * Formatting options for Periods In Direct Quotes
     */
    public \DeepLSDK\Enums\CommaAfterConjunctiveAdverbsEnum $periods_in_direct_quotes;
    /**
     * Formatting options for Periods In Uppercase Initialisms And Acronyms
     */
    public \DeepLSDK\Enums\SpaceBetweenArabicNumeralsAndUnitEnum $periods_in_uppercase_initialisms_and_acronyms;
    /**
     * Formatting options for Plus Sign Usage
     */
    public \DeepLSDK\Enums\PlusSignUsageEnum $plus_sign_usage;
    /**
     * Formatting options for Possessives Of Proper Names Ending In S Style
     */
    public \DeepLSDK\Enums\PossessivesOfProperNamesEndingInSStyleEnum $possessives_of_proper_names_ending_in_s_style;
    /**
     * Formatting options for Quotation Mark
     */
    public \DeepLSDK\Enums\QuotationMarkEnum $quotation_mark;
    /**
     * Formatting options for Quotation Mark And Apostrophe
     */
    public \DeepLSDK\Enums\QuotationMarkAndApostropheEnum $quotation_mark_and_apostrophe;
    /**
     * Formatting options for Quotation Style
     */
    public \DeepLSDK\Enums\QuotationStyleEnum $quotation_style;
    /**
     * Formatting options for Range Indicator
     */
    public \DeepLSDK\Enums\RangeIndicatorEnum $range_indicator;
    /**
     * Formatting options for Related Phrases Indicator
     */
    public \DeepLSDK\Enums\RelatedPhrasesIndicatorEnum $related_phrases_indicator;
    /**
     * Formatting options for Round Brackets
     */
    public \DeepLSDK\Enums\RoundBracketsEnum $round_brackets;
    /**
     * Formatting options for Salutation
     */
    public \DeepLSDK\Enums\SalutationEnum $salutation;
    /**
     * Formatting options for Sentence Break Indicator
     */
    public \DeepLSDK\Enums\SentenceBreakIndicatorEnum $sentence_break_indicator;
    /**
     * Formatting options for Serial Comma
     */
    public \DeepLSDK\Enums\SerialCommaEnum $serial_comma;
    /**
     * Formatting options for Setting Off Non Quoted Phrases
     */
    public \DeepLSDK\Enums\SettingOffNonQuotedPhrasesEnum $setting_off_non_quoted_phrases;
    /**
     * Formatting options for Slash
     */
    public \DeepLSDK\Enums\SlashEnum $slash;
    /**
     * Formatting options for Slash Usage
     */
    public \DeepLSDK\Enums\SlashUsageEnum $slash_usage;
    /**
     * Formatting options for Spacing And Punctuation
     */
    public \DeepLSDK\Enums\SpacingAndPunctuationEnum $spacing_and_punctuation;
    /**
     * Formatting options for Text In Round Brackets Referring To Previous Sentence
     */
    public \DeepLSDK\Enums\TextInRoundBracketsReferringToPreviousSentenceEnum $text_in_round_brackets_referring_to_previous_sentence;
    /**
     * Formatting options for Text In Round Brackets Supplementing Preceding Text
     */
    public \DeepLSDK\Enums\TextInRoundBracketsSupplementingPrecedingTextEnum $text_in_round_brackets_supplementing_preceding_text;
    /**
     * Formatting options for Titles Of Books And Newspapers
     */
    public \DeepLSDK\Enums\TitlesOfBooksAndNewspapersEnum $titles_of_books_and_newspapers;
    /**
     * Formatting options for Titles Of Creative Works Trade Names Laws And Regulations
     */
    public \DeepLSDK\Enums\TitlesOfCreativeWorksTradeNamesLawsAndRegulationsEnum $titles_of_creative_works_trade_names_laws_and_regulations;
    /**
     * Formatting options for Uppercase Acronyms
     */
    public \DeepLSDK\Enums\UppercaseAcronymsEnum $uppercase_acronyms;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'abbreviations' => is_string($value) ? $this->abbreviations = \DeepLSDK\Enums\Abbreviations\RulesPunctuationEnum::from($value) : parent::assignMember($name, $value),
            'acronyms' => is_string($value) ? $this->acronyms = \DeepLSDK\Enums\AcronymsEnum::from($value) : parent::assignMember($name, $value),
            'ampersand_abbreviation_spacing' => is_string($value) ? $this->ampersand_abbreviation_spacing = \DeepLSDK\Enums\AmpersandAbbreviationSpacingEnum::from($value) : parent::assignMember($name, $value),
            'ampersand_usage' => is_string($value) ? $this->ampersand_usage = \DeepLSDK\Enums\AmpersandUsageEnum::from($value) : parent::assignMember($name, $value),
            'apostrophe' => is_string($value) ? $this->apostrophe = \DeepLSDK\Enums\ApostropheEnum::from($value) : parent::assignMember($name, $value),
            'bracket' => is_string($value) ? $this->bracket = \DeepLSDK\Enums\BracketEnum::from($value) : parent::assignMember($name, $value),
            'chinese_mixed_with_english' => is_string($value) ? $this->chinese_mixed_with_english = \DeepLSDK\Enums\ChineseMixedWithEnglishEnum::from($value) : parent::assignMember($name, $value),
            'colon' => is_string($value) ? $this->colon = \DeepLSDK\Enums\ColonEnum::from($value) : parent::assignMember($name, $value),
            'colon_between_hours_and_minutes_or_chapters_and_verses' => is_string($value) ? $this->colon_between_hours_and_minutes_or_chapters_and_verses = \DeepLSDK\Enums\ColonBetweenHoursAndMinutesOrChaptersAndVersesEnum::from($value) : parent::assignMember($name, $value),
            'colon_in_heading' => is_string($value) ? $this->colon_in_heading = \DeepLSDK\Enums\ColonInHeadingEnum::from($value) : parent::assignMember($name, $value),
            'colon_to_replace_versus_or_to' => is_string($value) ? $this->colon_to_replace_versus_or_to = \DeepLSDK\Enums\ColonBetweenHoursAndMinutesOrChaptersAndVersesEnum::from($value) : parent::assignMember($name, $value),
            'comma_after_conjunctive_adverbs' => is_string($value) ? $this->comma_after_conjunctive_adverbs = \DeepLSDK\Enums\CommaAfterConjunctiveAdverbsEnum::from($value) : parent::assignMember($name, $value),
            'comma_after_i_e_and_e_g' => is_string($value) ? $this->comma_after_i_e_and_e_g = \DeepLSDK\Enums\CommaAfterConjunctiveAdverbsEnum::from($value) : parent::assignMember($name, $value),
            'comma_after_short_introductory_phrase' => is_string($value) ? $this->comma_after_short_introductory_phrase = \DeepLSDK\Enums\CommaAfterConjunctiveAdverbsEnum::from($value) : parent::assignMember($name, $value),
            'comma_and_semicolon' => is_string($value) ? $this->comma_and_semicolon = \DeepLSDK\Enums\CommaAndSemicolonEnum::from($value) : parent::assignMember($name, $value),
            'corner_bracket_and_periods' => is_string($value) ? $this->corner_bracket_and_periods = \DeepLSDK\Enums\CornerBracketAndPeriodsEnum::from($value) : parent::assignMember($name, $value),
            'corner_brackets_and_periods' => is_string($value) ? $this->corner_brackets_and_periods = \DeepLSDK\Enums\CornerBracketsAndPeriodsEnum::from($value) : parent::assignMember($name, $value),
            'dash' => is_string($value) ? $this->dash = \DeepLSDK\Enums\DashEnum::from($value) : parent::assignMember($name, $value),
            'ellipsis' => is_string($value) ? $this->ellipsis = \DeepLSDK\Enums\EllipsisEnum::from($value) : parent::assignMember($name, $value),
            'em_dash' => is_string($value) ? $this->em_dash = \DeepLSDK\Enums\EmDashEnum::from($value) : parent::assignMember($name, $value),
            'emphasis' => is_string($value) ? $this->emphasis = \DeepLSDK\Enums\EmphasisEnum::from($value) : parent::assignMember($name, $value),
            'exclamation_marks' => is_string($value) ? $this->exclamation_marks = \DeepLSDK\Enums\SpaceBetweenArabicNumeralsAndUnitEnum::from($value) : parent::assignMember($name, $value),
            'explanatory_note_indicator' => is_string($value) ? $this->explanatory_note_indicator = \DeepLSDK\Enums\ExplanatoryNoteIndicatorEnum::from($value) : parent::assignMember($name, $value),
            'full_sentence_in_round_brackets' => is_string($value) ? $this->full_sentence_in_round_brackets = \DeepLSDK\Enums\FullSentenceInRoundBracketsEnum::from($value) : parent::assignMember($name, $value),
            'highlighting_specific_expressions' => is_string($value) ? $this->highlighting_specific_expressions = \DeepLSDK\Enums\HighlightingSpecificExpressionsEnum::from($value) : parent::assignMember($name, $value),
            'japanese_reference_materials' => is_string($value) ? $this->japanese_reference_materials = \DeepLSDK\Enums\EmphasisEnum::from($value) : parent::assignMember($name, $value),
            'parentheses_for_supplementary_information' => is_string($value) ? $this->parentheses_for_supplementary_information = \DeepLSDK\Enums\ParenthesesForSupplementaryInformationEnum::from($value) : parent::assignMember($name, $value),
            'passage_of_time_and_movement_between_locations' => is_string($value) ? $this->passage_of_time_and_movement_between_locations = \DeepLSDK\Enums\EmDashEnum::from($value) : parent::assignMember($name, $value),
            'periods_and_commas' => is_string($value) ? $this->periods_and_commas = \DeepLSDK\Enums\PeriodsAndCommasEnum::from($value) : parent::assignMember($name, $value),
            'periods_in_academic_degrees' => is_string($value) ? $this->periods_in_academic_degrees = \DeepLSDK\Enums\CommaAfterConjunctiveAdverbsEnum::from($value) : parent::assignMember($name, $value),
            'periods_in_direct_quotes' => is_string($value) ? $this->periods_in_direct_quotes = \DeepLSDK\Enums\CommaAfterConjunctiveAdverbsEnum::from($value) : parent::assignMember($name, $value),
            'periods_in_uppercase_initialisms_and_acronyms' => is_string($value) ? $this->periods_in_uppercase_initialisms_and_acronyms = \DeepLSDK\Enums\SpaceBetweenArabicNumeralsAndUnitEnum::from($value) : parent::assignMember($name, $value),
            'plus_sign_usage' => is_string($value) ? $this->plus_sign_usage = \DeepLSDK\Enums\PlusSignUsageEnum::from($value) : parent::assignMember($name, $value),
            'possessives_of_proper_names_ending_in_s_style' => is_string($value) ? $this->possessives_of_proper_names_ending_in_s_style = \DeepLSDK\Enums\PossessivesOfProperNamesEndingInSStyleEnum::from($value) : parent::assignMember($name, $value),
            'quotation_mark' => is_string($value) ? $this->quotation_mark = \DeepLSDK\Enums\QuotationMarkEnum::from($value) : parent::assignMember($name, $value),
            'quotation_mark_and_apostrophe' => is_string($value) ? $this->quotation_mark_and_apostrophe = \DeepLSDK\Enums\QuotationMarkAndApostropheEnum::from($value) : parent::assignMember($name, $value),
            'quotation_style' => is_string($value) ? $this->quotation_style = \DeepLSDK\Enums\QuotationStyleEnum::from($value) : parent::assignMember($name, $value),
            'range_indicator' => is_string($value) ? $this->range_indicator = \DeepLSDK\Enums\RangeIndicatorEnum::from($value) : parent::assignMember($name, $value),
            'related_phrases_indicator' => is_string($value) ? $this->related_phrases_indicator = \DeepLSDK\Enums\RelatedPhrasesIndicatorEnum::from($value) : parent::assignMember($name, $value),
            'round_brackets' => is_string($value) ? $this->round_brackets = \DeepLSDK\Enums\RoundBracketsEnum::from($value) : parent::assignMember($name, $value),
            'salutation' => is_string($value) ? $this->salutation = \DeepLSDK\Enums\SalutationEnum::from($value) : parent::assignMember($name, $value),
            'sentence_break_indicator' => is_string($value) ? $this->sentence_break_indicator = \DeepLSDK\Enums\SentenceBreakIndicatorEnum::from($value) : parent::assignMember($name, $value),
            'serial_comma' => is_string($value) ? $this->serial_comma = \DeepLSDK\Enums\SerialCommaEnum::from($value) : parent::assignMember($name, $value),
            'setting_off_non_quoted_phrases' => is_string($value) ? $this->setting_off_non_quoted_phrases = \DeepLSDK\Enums\SettingOffNonQuotedPhrasesEnum::from($value) : parent::assignMember($name, $value),
            'slash' => is_string($value) ? $this->slash = \DeepLSDK\Enums\SlashEnum::from($value) : parent::assignMember($name, $value),
            'slash_usage' => is_string($value) ? $this->slash_usage = \DeepLSDK\Enums\SlashUsageEnum::from($value) : parent::assignMember($name, $value),
            'spacing_and_punctuation' => is_string($value) ? $this->spacing_and_punctuation = \DeepLSDK\Enums\SpacingAndPunctuationEnum::from($value) : parent::assignMember($name, $value),
            'text_in_round_brackets_referring_to_previous_sentence' => is_string($value) ? $this->text_in_round_brackets_referring_to_previous_sentence = \DeepLSDK\Enums\TextInRoundBracketsReferringToPreviousSentenceEnum::from($value) : parent::assignMember($name, $value),
            'text_in_round_brackets_supplementing_preceding_text' => is_string($value) ? $this->text_in_round_brackets_supplementing_preceding_text = \DeepLSDK\Enums\TextInRoundBracketsSupplementingPrecedingTextEnum::from($value) : parent::assignMember($name, $value),
            'titles_of_books_and_newspapers' => is_string($value) ? $this->titles_of_books_and_newspapers = \DeepLSDK\Enums\TitlesOfBooksAndNewspapersEnum::from($value) : parent::assignMember($name, $value),
            'titles_of_creative_works_trade_names_laws_and_regulations' => is_string($value) ? $this->titles_of_creative_works_trade_names_laws_and_regulations = \DeepLSDK\Enums\TitlesOfCreativeWorksTradeNamesLawsAndRegulationsEnum::from($value) : parent::assignMember($name, $value),
            'uppercase_acronyms' => is_string($value) ? $this->uppercase_acronyms = \DeepLSDK\Enums\UppercaseAcronymsEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
