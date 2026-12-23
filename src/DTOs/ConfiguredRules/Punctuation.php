<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\ConfiguredRules;

use \DeepLSDK\Enums\{
    Abbreviations, Acronyms, AmpersandAbbreviationSpacing, AmpersandUsage, Apostrophe, Bracket, ChineseMixedWithEnglish,
    Colon, ColonBetweenHoursAndMinutesOrChaptersAndVerses, ColonInHeading, ColonToReplaceVersusOrTo,
    CommaAfterConjunctiveAdverbs, CommaAfterIEAndEG, CommaAfterShortIntroductoryPhrase, CommaAndSemicolon,
    CornerBracketAndPeriods, CornerBracketsAndPeriods, Dash, Ellipsis, EmDash, Emphasis, ExclamationMarks,
    ExplanatoryNoteIndicator, FullSentenceInRoundBrackets, HighlightingSpecificExpressions, JapaneseReferenceMaterials,
    ParenthesesForSupplementaryInformation, PassageOfTimeAndMovementBetweenLocations, PeriodsAndCommas,
    PeriodsInAcademicDegrees, PeriodsInDirectQuotes, PeriodsInUppercaseInitialismsAndAcronyms, PlusSignUsage,
    PossessivesOfProperNamesEndingInSStyle, QuotationMark, QuotationMarkAndApostrophe, QuotationStyle, RangeIndicator,
    RelatedPhrasesIndicator, RoundBrackets, Salutation, SentenceBreakIndicator, SerialComma, SettingOffNonQuotedPhrases,
    Slash, SlashUsage, SpacingAndPunctuation, TextInRoundBracketsReferringToPreviousSentence,
    TextInRoundBracketsSupplementingPrecedingText, TitlesOfBooksAndNewspapers,
    TitlesOfCreativeWorksTradeNamesLawsAndRegulations, UppercaseAcronyms
};
use \SDKRuntime\Models\DTO;

final class Punctuation extends DTO
{
    public Abbreviations $abbreviations;

    public Acronyms $acronyms;

    public AmpersandAbbreviationSpacing $ampersand_abbreviation_spacing;

    public AmpersandUsage $ampersand_usage;

    public Apostrophe $apostrophe;

    public Bracket $bracket;

    public ChineseMixedWithEnglish $chinese_mixed_with_english;

    public Colon $colon;

    public ColonBetweenHoursAndMinutesOrChaptersAndVerses $colon_between_hours_and_minutes_or_chapters_and_verses;

    public ColonInHeading $colon_in_heading;

    public ColonToReplaceVersusOrTo $colon_to_replace_versus_or_to;

    public CommaAfterConjunctiveAdverbs $comma_after_conjunctive_adverbs;

    public CommaAfterIEAndEG $comma_after_i_e_and_e_g;

    public CommaAfterShortIntroductoryPhrase $comma_after_short_introductory_phrase;

    public CommaAndSemicolon $comma_and_semicolon;

    public CornerBracketAndPeriods $corner_bracket_and_periods;

    public CornerBracketsAndPeriods $corner_brackets_and_periods;

    public Dash $dash;

    public Ellipsis $ellipsis;

    public EmDash $em_dash;

    public Emphasis $emphasis;

    public ExclamationMarks $exclamation_marks;

    public ExplanatoryNoteIndicator $explanatory_note_indicator;

    public FullSentenceInRoundBrackets $full_sentence_in_round_brackets;

    public HighlightingSpecificExpressions $highlighting_specific_expressions;

    public JapaneseReferenceMaterials $japanese_reference_materials;

    public ParenthesesForSupplementaryInformation $parentheses_for_supplementary_information;

    public PassageOfTimeAndMovementBetweenLocations $passage_of_time_and_movement_between_locations;

    public PeriodsAndCommas $periods_and_commas;

    public PeriodsInAcademicDegrees $periods_in_academic_degrees;

    public PeriodsInDirectQuotes $periods_in_direct_quotes;

    public PeriodsInUppercaseInitialismsAndAcronyms $periods_in_uppercase_initialisms_and_acronyms;

    public PlusSignUsage $plus_sign_usage;

    public PossessivesOfProperNamesEndingInSStyle $possessives_of_proper_names_ending_in_s_style;

    public QuotationMark $quotation_mark;

    public QuotationMarkAndApostrophe $quotation_mark_and_apostrophe;

    public QuotationStyle $quotation_style;

    public RangeIndicator $range_indicator;

    public RelatedPhrasesIndicator $related_phrases_indicator;

    public RoundBrackets $round_brackets;

    public Salutation $salutation;

    public SentenceBreakIndicator $sentence_break_indicator;

    public SerialComma $serial_comma;

    public SettingOffNonQuotedPhrases $setting_off_non_quoted_phrases;

    public Slash $slash;

    public SlashUsage $slash_usage;

    public SpacingAndPunctuation $spacing_and_punctuation;

    public TextInRoundBracketsReferringToPreviousSentence $text_in_round_brackets_referring_to_previous_sentence;

    public TextInRoundBracketsSupplementingPrecedingText $text_in_round_brackets_supplementing_preceding_text;

    public TitlesOfBooksAndNewspapers $titles_of_books_and_newspapers;

    public TitlesOfCreativeWorksTradeNamesLawsAndRegulations $titles_of_creative_works_trade_names_laws_and_regulations;

    public UppercaseAcronyms $uppercase_acronyms;
}
