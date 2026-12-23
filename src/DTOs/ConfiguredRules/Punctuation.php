<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\ConfiguredRules;

use \DeepLSDK\Enums\ConfiguredRules\{
    PunctuationAbbreviations, PunctuationAcronyms, PunctuationAmpersandAbbreviationSpacing, PunctuationAmpersandUsage,
    PunctuationApostrophe, PunctuationBracket, PunctuationChineseMixedWithEnglish, PunctuationColon,
    PunctuationColonBetweenHoursAndMinutesOrChaptersAndVerses, PunctuationColonInHeading,
    PunctuationColonToReplaceVersusOrTo, PunctuationCommaAfterConjunctiveAdverbs, PunctuationCommaAfterIEAndEG,
    PunctuationCommaAfterShortIntroductoryPhrase, PunctuationCommaAndSemicolon, PunctuationCornerBracketAndPeriods,
    PunctuationCornerBracketsAndPeriods, PunctuationDash, PunctuationEllipsis, PunctuationEmDash, PunctuationEmphasis,
    PunctuationExclamationMarks, PunctuationExplanatoryNoteIndicator, PunctuationFullSentenceInRoundBrackets,
    PunctuationHighlightingSpecificExpressions, PunctuationJapaneseReferenceMaterials,
    PunctuationParenthesesForSupplementaryInformation, PunctuationPassageOfTimeAndMovementBetweenLocations,
    PunctuationPeriodsAndCommas, PunctuationPeriodsInAcademicDegrees, PunctuationPeriodsInDirectQuotes,
    PunctuationPeriodsInUppercaseInitialismsAndAcronyms, PunctuationPlusSignUsage,
    PunctuationPossessivesOfProperNamesEndingInSStyle, PunctuationQuotationMark, PunctuationQuotationMarkAndApostrophe,
    PunctuationQuotationStyle, PunctuationRangeIndicator, PunctuationRelatedPhrasesIndicator, PunctuationRoundBrackets,
    PunctuationSalutation, PunctuationSentenceBreakIndicator, PunctuationSerialComma,
    PunctuationSettingOffNonQuotedPhrases, PunctuationSlash, PunctuationSlashUsage, PunctuationSpacingAndPunctuation,
    PunctuationTextInRoundBracketsReferringToPreviousSentence, PunctuationTextInRoundBracketsSupplementingPrecedingText,
    PunctuationTitlesOfBooksAndNewspapers, PunctuationTitlesOfCreativeWorksTradeNamesLawsAndRegulations,
    PunctuationUppercaseAcronyms
};
use \SDKRuntime\Models\DTO;

final class Punctuation extends DTO
{
    public PunctuationAbbreviations $abbreviations;

    public PunctuationAcronyms $acronyms;

    public PunctuationAmpersandAbbreviationSpacing $ampersand_abbreviation_spacing;

    public PunctuationAmpersandUsage $ampersand_usage;

    public PunctuationApostrophe $apostrophe;

    public PunctuationBracket $bracket;

    public PunctuationChineseMixedWithEnglish $chinese_mixed_with_english;

    public PunctuationColon $colon;

    public PunctuationColonBetweenHoursAndMinutesOrChaptersAndVerses $colon_between_hours_and_minutes_or_chapters_and_verses;

    public PunctuationColonInHeading $colon_in_heading;

    public PunctuationColonToReplaceVersusOrTo $colon_to_replace_versus_or_to;

    public PunctuationCommaAfterConjunctiveAdverbs $comma_after_conjunctive_adverbs;

    public PunctuationCommaAfterIEAndEG $comma_after_i_e_and_e_g;

    public PunctuationCommaAfterShortIntroductoryPhrase $comma_after_short_introductory_phrase;

    public PunctuationCommaAndSemicolon $comma_and_semicolon;

    public PunctuationCornerBracketAndPeriods $corner_bracket_and_periods;

    public PunctuationCornerBracketsAndPeriods $corner_brackets_and_periods;

    public PunctuationDash $dash;

    public PunctuationEllipsis $ellipsis;

    public PunctuationEmDash $em_dash;

    public PunctuationEmphasis $emphasis;

    public PunctuationExclamationMarks $exclamation_marks;

    public PunctuationExplanatoryNoteIndicator $explanatory_note_indicator;

    public PunctuationFullSentenceInRoundBrackets $full_sentence_in_round_brackets;

    public PunctuationHighlightingSpecificExpressions $highlighting_specific_expressions;

    public PunctuationJapaneseReferenceMaterials $japanese_reference_materials;

    public PunctuationParenthesesForSupplementaryInformation $parentheses_for_supplementary_information;

    public PunctuationPassageOfTimeAndMovementBetweenLocations $passage_of_time_and_movement_between_locations;

    public PunctuationPeriodsAndCommas $periods_and_commas;

    public PunctuationPeriodsInAcademicDegrees $periods_in_academic_degrees;

    public PunctuationPeriodsInDirectQuotes $periods_in_direct_quotes;

    public PunctuationPeriodsInUppercaseInitialismsAndAcronyms $periods_in_uppercase_initialisms_and_acronyms;

    public PunctuationPlusSignUsage $plus_sign_usage;

    public PunctuationPossessivesOfProperNamesEndingInSStyle $possessives_of_proper_names_ending_in_s_style;

    public PunctuationQuotationMark $quotation_mark;

    public PunctuationQuotationMarkAndApostrophe $quotation_mark_and_apostrophe;

    public PunctuationQuotationStyle $quotation_style;

    public PunctuationRangeIndicator $range_indicator;

    public PunctuationRelatedPhrasesIndicator $related_phrases_indicator;

    public PunctuationRoundBrackets $round_brackets;

    public PunctuationSalutation $salutation;

    public PunctuationSentenceBreakIndicator $sentence_break_indicator;

    public PunctuationSerialComma $serial_comma;

    public PunctuationSettingOffNonQuotedPhrases $setting_off_non_quoted_phrases;

    public PunctuationSlash $slash;

    public PunctuationSlashUsage $slash_usage;

    public PunctuationSpacingAndPunctuation $spacing_and_punctuation;

    public PunctuationTextInRoundBracketsReferringToPreviousSentence $text_in_round_brackets_referring_to_previous_sentence;

    public PunctuationTextInRoundBracketsSupplementingPrecedingText $text_in_round_brackets_supplementing_preceding_text;

    public PunctuationTitlesOfBooksAndNewspapers $titles_of_books_and_newspapers;

    public PunctuationTitlesOfCreativeWorksTradeNamesLawsAndRegulations $titles_of_creative_works_trade_names_laws_and_regulations;

    public PunctuationUppercaseAcronyms $uppercase_acronyms;
}
