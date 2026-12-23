<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\ConfiguredRules;

use \DeepLSDK\Enums\ConfiguredRules\{
    StyleAndToneAbbreviations, StyleAndToneAddressingNonBinaryPeople, StyleAndToneAddressingTheReader,
    StyleAndToneAnglicisms, StyleAndToneBinaryRepresentationOfGender, StyleAndToneComplexSentences,
    StyleAndToneCountryNames, StyleAndToneDeclarativeEndings, StyleAndToneDefaultFirstPersonPronoun,
    StyleAndToneDefaultSecondPersonPronoun, StyleAndToneDirectionalLanguage, StyleAndToneDoubleNegatives,
    StyleAndToneFormality, StyleAndToneGenderNeutralLanguageReadability, StyleAndToneGenderUnspecified,
    StyleAndToneGenderUnspecifiedOrMixed, StyleAndToneIdiomsColloquialismsAndCultureSpecificReferences,
    StyleAndToneInflectedWordsMasculineNounAgreement, StyleAndToneInstructionsStyle, StyleAndToneMixingStyles,
    StyleAndToneModalVerbs, StyleAndTonePersonalVsImpersonalStyle, StyleAndTonePositiveVsNegativeLanguage,
    StyleAndToneProximityAgreement, StyleAndToneReaderActionRequired, StyleAndToneRedundantIntroductoryPhrases,
    StyleAndToneRedundantPhrases, StyleAndToneReferringToNonBinaryPeople, StyleAndToneShortVsLongWords,
    StyleAndToneSimpleWordsAndSentences, StyleAndToneTextPositionReferences, StyleAndToneTone,
    StyleAndToneVerbalVsNominalStyle
};
use \SDKRuntime\Models\DTO;

final class StyleAndTone extends DTO
{
    public StyleAndToneAbbreviations $abbreviations;

    public StyleAndToneAddressingNonBinaryPeople $addressing_non_binary_people;

    public StyleAndToneAddressingTheReader $addressing_the_reader;

    public StyleAndToneAnglicisms $anglicisms;

    public StyleAndToneBinaryRepresentationOfGender $binary_representation_of_gender;

    public StyleAndToneComplexSentences $complex_sentences;

    public StyleAndToneCountryNames $country_names;

    public StyleAndToneDeclarativeEndings $declarative_endings;

    public StyleAndToneDefaultFirstPersonPronoun $default_first_person_pronoun;

    public StyleAndToneDefaultSecondPersonPronoun $default_second_person_pronoun;

    public StyleAndToneDirectionalLanguage $directional_language;

    public StyleAndToneDoubleNegatives $double_negatives;

    public StyleAndToneFormality $formality;

    public StyleAndToneGenderNeutralLanguageReadability $gender_neutral_language_readability;

    public StyleAndToneGenderUnspecified $gender_unspecified;

    public StyleAndToneGenderUnspecifiedOrMixed $gender_unspecified_or_mixed;

    public StyleAndToneIdiomsColloquialismsAndCultureSpecificReferences $idioms_colloquialisms_and_culture_specific_references;

    public StyleAndToneInflectedWordsMasculineNounAgreement $inflected_words_masculine_noun_agreement;

    public StyleAndToneInstructionsStyle $instructions_style;

    public StyleAndToneMixingStyles $mixing_styles;

    public StyleAndToneModalVerbs $modal_verbs;

    public StyleAndTonePersonalVsImpersonalStyle $personal_vs_impersonal_style;

    public StyleAndTonePositiveVsNegativeLanguage $positive_vs_negative_language;

    public StyleAndToneProximityAgreement $proximity_agreement;

    public StyleAndToneReaderActionRequired $reader_action_required;

    public StyleAndToneRedundantIntroductoryPhrases $redundant_introductory_phrases;

    public StyleAndToneRedundantPhrases $redundant_phrases;

    public StyleAndToneReferringToNonBinaryPeople $referring_to_non_binary_people;

    public StyleAndToneShortVsLongWords $short_vs_long_words;

    public StyleAndToneSimpleWordsAndSentences $simple_words_and_sentences;

    public StyleAndToneTextPositionReferences $text_position_references;

    public StyleAndToneTone $tone;

    public StyleAndToneVerbalVsNominalStyle $verbal_vs_nominal_style;
}
