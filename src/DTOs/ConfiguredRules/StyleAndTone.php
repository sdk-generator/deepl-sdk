<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\ConfiguredRules;

use \DeepLSDK\Enums\{
    Abbreviations2, AddressingNonBinaryPeople, AddressingTheReader, Anglicisms, BinaryRepresentationOfGender,
    ComplexSentences, CountryNames, DeclarativeEndings, DefaultFirstPersonPronoun, DefaultSecondPersonPronoun,
    DirectionalLanguage, DoubleNegatives, Formality2, GenderNeutralLanguageReadability, GenderUnspecified,
    GenderUnspecifiedOrMixed, IdiomsColloquialismsAndCultureSpecificReferences, InflectedWordsMasculineNounAgreement,
    InstructionsStyle, MixingStyles, ModalVerbs, PersonalVsImpersonalStyle, PositiveVsNegativeLanguage,
    ProximityAgreement, ReaderActionRequired, RedundantIntroductoryPhrases, RedundantPhrases,
    ReferringToNonBinaryPeople, ShortVsLongWords, SimpleWordsAndSentences, TextPositionReferences, Tone,
    VerbalVsNominalStyle
};
use \SDKRuntime\Models\DTO;

final class StyleAndTone extends DTO
{
    public Abbreviations2 $abbreviations;

    public AddressingNonBinaryPeople $addressing_non_binary_people;

    public AddressingTheReader $addressing_the_reader;

    public Anglicisms $anglicisms;

    public BinaryRepresentationOfGender $binary_representation_of_gender;

    public ComplexSentences $complex_sentences;

    public CountryNames $country_names;

    public DeclarativeEndings $declarative_endings;

    public DefaultFirstPersonPronoun $default_first_person_pronoun;

    public DefaultSecondPersonPronoun $default_second_person_pronoun;

    public DirectionalLanguage $directional_language;

    public DoubleNegatives $double_negatives;

    public Formality2 $formality;

    public GenderNeutralLanguageReadability $gender_neutral_language_readability;

    public GenderUnspecified $gender_unspecified;

    public GenderUnspecifiedOrMixed $gender_unspecified_or_mixed;

    public IdiomsColloquialismsAndCultureSpecificReferences $idioms_colloquialisms_and_culture_specific_references;

    public InflectedWordsMasculineNounAgreement $inflected_words_masculine_noun_agreement;

    public InstructionsStyle $instructions_style;

    public MixingStyles $mixing_styles;

    public ModalVerbs $modal_verbs;

    public PersonalVsImpersonalStyle $personal_vs_impersonal_style;

    public PositiveVsNegativeLanguage $positive_vs_negative_language;

    public ProximityAgreement $proximity_agreement;

    public ReaderActionRequired $reader_action_required;

    public RedundantIntroductoryPhrases $redundant_introductory_phrases;

    public RedundantPhrases $redundant_phrases;

    public ReferringToNonBinaryPeople $referring_to_non_binary_people;

    public ShortVsLongWords $short_vs_long_words;

    public SimpleWordsAndSentences $simple_words_and_sentences;

    public TextPositionReferences $text_position_references;

    public Tone $tone;

    public VerbalVsNominalStyle $verbal_vs_nominal_style;
}
