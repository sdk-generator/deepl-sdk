<?php

declare(strict_types=1);

namespace DeepLSDK\DTOs\ConfiguredRules;

final class AndToneDTO extends \SDKGenerator\Runtime\DTO
{
    /**
     * Formatting options for Abbreviations
     */
    public \DeepLSDK\Enums\Abbreviations\AndToneEnum $abbreviations;
    /**
     * Formatting options for Addressing Non Binary People
     */
    public \DeepLSDK\Enums\AddressingNonBinaryPeopleEnum $addressing_non_binary_people;
    /**
     * Formatting options for Addressing The Reader
     */
    public \DeepLSDK\Enums\AddressingTheReaderEnum $addressing_the_reader;
    /**
     * Formatting options for Anglicisms
     */
    public \DeepLSDK\Enums\AnglicismsEnum $anglicisms;
    /**
     * Formatting options for Binary Representation Of Gender
     */
    public \DeepLSDK\Enums\BinaryRepresentationOfGenderEnum $binary_representation_of_gender;
    /**
     * Formatting options for Complex Sentences
     */
    public \DeepLSDK\Enums\ComplexSentencesEnum $complex_sentences;
    /**
     * Formatting options for Country Names
     */
    public \DeepLSDK\Enums\CountryNamesEnum $country_names;
    /**
     * Formatting options for Declarative Endings
     */
    public \DeepLSDK\Enums\DeclarativeEndingsEnum $declarative_endings;
    /**
     * Formatting options for Default First Person Pronoun
     */
    public \DeepLSDK\Enums\DefaultFirstPersonPronounEnum $default_first_person_pronoun;
    /**
     * Formatting options for Default Second Person Pronoun
     */
    public \DeepLSDK\Enums\DefaultSecondPersonPronounEnum $default_second_person_pronoun;
    /**
     * Formatting options for Directional Language
     */
    public \DeepLSDK\Enums\DirectionalLanguageEnum $directional_language;
    /**
     * Formatting options for Double Negatives
     */
    public \DeepLSDK\Enums\DoubleNegativesEnum $double_negatives;
    /**
     * Formatting options for Formality
     */
    public \DeepLSDK\Enums\Formality\AndToneEnum $formality;
    /**
     * Formatting options for Gender Neutral Language Readability
     */
    public \DeepLSDK\Enums\GenderNeutralLanguageReadabilityEnum $gender_neutral_language_readability;
    /**
     * Formatting options for Gender Unspecified
     */
    public \DeepLSDK\Enums\GenderUnspecifiedEnum $gender_unspecified;
    /**
     * Formatting options for Gender Unspecified Or Mixed
     */
    public \DeepLSDK\Enums\GenderUnspecifiedOrMixedEnum $gender_unspecified_or_mixed;
    /**
     * Formatting options for Idioms Colloquialisms And Culture Specific References
     */
    public \DeepLSDK\Enums\SpaceBetweenArabicNumeralsAndUnitEnum $idioms_colloquialisms_and_culture_specific_references;
    /**
     * Formatting options for Inflected Words Masculine Noun Agreement
     */
    public \DeepLSDK\Enums\InflectedWordsMasculineNounAgreementEnum $inflected_words_masculine_noun_agreement;
    /**
     * Formatting options for Instructions Style
     */
    public \DeepLSDK\Enums\InstructionsStyleEnum $instructions_style;
    /**
     * Formatting options for Mixing Styles
     */
    public \DeepLSDK\Enums\MixingStylesEnum $mixing_styles;
    /**
     * Formatting options for Modal Verbs
     */
    public \DeepLSDK\Enums\ModalVerbsEnum $modal_verbs;
    /**
     * Formatting options for Personal Vs Impersonal Style
     */
    public \DeepLSDK\Enums\PersonalVsImpersonalStyleEnum $personal_vs_impersonal_style;
    /**
     * Formatting options for Positive Vs Negative Language
     */
    public \DeepLSDK\Enums\PositiveVsNegativeLanguageEnum $positive_vs_negative_language;
    /**
     * Formatting options for Proximity Agreement
     */
    public \DeepLSDK\Enums\ProximityAgreementEnum $proximity_agreement;
    /**
     * Formatting options for Reader Action Required
     */
    public \DeepLSDK\Enums\ReaderActionRequiredEnum $reader_action_required;
    /**
     * Formatting options for Redundant Introductory Phrases
     */
    public \DeepLSDK\Enums\RedundantIntroductoryPhrasesEnum $redundant_introductory_phrases;
    /**
     * Formatting options for Redundant Phrases
     */
    public \DeepLSDK\Enums\RedundantPhrasesEnum $redundant_phrases;
    /**
     * Formatting options for Referring To Non Binary People
     */
    public \DeepLSDK\Enums\ReferringToNonBinaryPeopleEnum $referring_to_non_binary_people;
    /**
     * Formatting options for Short Vs Long Words
     */
    public \DeepLSDK\Enums\ShortVsLongWordsEnum $short_vs_long_words;
    /**
     * Formatting options for Simple Words And Sentences
     */
    public \DeepLSDK\Enums\SimpleWordsAndSentencesEnum $simple_words_and_sentences;
    /**
     * Formatting options for Text Position References
     */
    public \DeepLSDK\Enums\TextPositionReferencesEnum $text_position_references;
    /**
     * Formatting options for Tone
     */
    public \DeepLSDK\Enums\ToneEnum $tone;
    /**
     * Formatting options for Verbal Vs Nominal Style
     */
    public \DeepLSDK\Enums\VerbalVsNominalStyleEnum $verbal_vs_nominal_style;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'abbreviations' => is_string($value) ? $this->abbreviations = \DeepLSDK\Enums\Abbreviations\AndToneEnum::from($value) : parent::assignMember($name, $value),
            'addressing_non_binary_people' => is_string($value) ? $this->addressing_non_binary_people = \DeepLSDK\Enums\AddressingNonBinaryPeopleEnum::from($value) : parent::assignMember($name, $value),
            'addressing_the_reader' => is_string($value) ? $this->addressing_the_reader = \DeepLSDK\Enums\AddressingTheReaderEnum::from($value) : parent::assignMember($name, $value),
            'anglicisms' => is_string($value) ? $this->anglicisms = \DeepLSDK\Enums\AnglicismsEnum::from($value) : parent::assignMember($name, $value),
            'binary_representation_of_gender' => is_string($value) ? $this->binary_representation_of_gender = \DeepLSDK\Enums\BinaryRepresentationOfGenderEnum::from($value) : parent::assignMember($name, $value),
            'complex_sentences' => is_string($value) ? $this->complex_sentences = \DeepLSDK\Enums\ComplexSentencesEnum::from($value) : parent::assignMember($name, $value),
            'country_names' => is_string($value) ? $this->country_names = \DeepLSDK\Enums\CountryNamesEnum::from($value) : parent::assignMember($name, $value),
            'declarative_endings' => is_string($value) ? $this->declarative_endings = \DeepLSDK\Enums\DeclarativeEndingsEnum::from($value) : parent::assignMember($name, $value),
            'default_first_person_pronoun' => is_string($value) ? $this->default_first_person_pronoun = \DeepLSDK\Enums\DefaultFirstPersonPronounEnum::from($value) : parent::assignMember($name, $value),
            'default_second_person_pronoun' => is_string($value) ? $this->default_second_person_pronoun = \DeepLSDK\Enums\DefaultSecondPersonPronounEnum::from($value) : parent::assignMember($name, $value),
            'directional_language' => is_string($value) ? $this->directional_language = \DeepLSDK\Enums\DirectionalLanguageEnum::from($value) : parent::assignMember($name, $value),
            'double_negatives' => is_string($value) ? $this->double_negatives = \DeepLSDK\Enums\DoubleNegativesEnum::from($value) : parent::assignMember($name, $value),
            'formality' => is_string($value) ? $this->formality = \DeepLSDK\Enums\Formality\AndToneEnum::from($value) : parent::assignMember($name, $value),
            'gender_neutral_language_readability' => is_string($value) ? $this->gender_neutral_language_readability = \DeepLSDK\Enums\GenderNeutralLanguageReadabilityEnum::from($value) : parent::assignMember($name, $value),
            'gender_unspecified' => is_string($value) ? $this->gender_unspecified = \DeepLSDK\Enums\GenderUnspecifiedEnum::from($value) : parent::assignMember($name, $value),
            'gender_unspecified_or_mixed' => is_string($value) ? $this->gender_unspecified_or_mixed = \DeepLSDK\Enums\GenderUnspecifiedOrMixedEnum::from($value) : parent::assignMember($name, $value),
            'idioms_colloquialisms_and_culture_specific_references' => is_string($value) ? $this->idioms_colloquialisms_and_culture_specific_references = \DeepLSDK\Enums\SpaceBetweenArabicNumeralsAndUnitEnum::from($value) : parent::assignMember($name, $value),
            'inflected_words_masculine_noun_agreement' => is_string($value) ? $this->inflected_words_masculine_noun_agreement = \DeepLSDK\Enums\InflectedWordsMasculineNounAgreementEnum::from($value) : parent::assignMember($name, $value),
            'instructions_style' => is_string($value) ? $this->instructions_style = \DeepLSDK\Enums\InstructionsStyleEnum::from($value) : parent::assignMember($name, $value),
            'mixing_styles' => is_string($value) ? $this->mixing_styles = \DeepLSDK\Enums\MixingStylesEnum::from($value) : parent::assignMember($name, $value),
            'modal_verbs' => is_string($value) ? $this->modal_verbs = \DeepLSDK\Enums\ModalVerbsEnum::from($value) : parent::assignMember($name, $value),
            'personal_vs_impersonal_style' => is_string($value) ? $this->personal_vs_impersonal_style = \DeepLSDK\Enums\PersonalVsImpersonalStyleEnum::from($value) : parent::assignMember($name, $value),
            'positive_vs_negative_language' => is_string($value) ? $this->positive_vs_negative_language = \DeepLSDK\Enums\PositiveVsNegativeLanguageEnum::from($value) : parent::assignMember($name, $value),
            'proximity_agreement' => is_string($value) ? $this->proximity_agreement = \DeepLSDK\Enums\ProximityAgreementEnum::from($value) : parent::assignMember($name, $value),
            'reader_action_required' => is_string($value) ? $this->reader_action_required = \DeepLSDK\Enums\ReaderActionRequiredEnum::from($value) : parent::assignMember($name, $value),
            'redundant_introductory_phrases' => is_string($value) ? $this->redundant_introductory_phrases = \DeepLSDK\Enums\RedundantIntroductoryPhrasesEnum::from($value) : parent::assignMember($name, $value),
            'redundant_phrases' => is_string($value) ? $this->redundant_phrases = \DeepLSDK\Enums\RedundantPhrasesEnum::from($value) : parent::assignMember($name, $value),
            'referring_to_non_binary_people' => is_string($value) ? $this->referring_to_non_binary_people = \DeepLSDK\Enums\ReferringToNonBinaryPeopleEnum::from($value) : parent::assignMember($name, $value),
            'short_vs_long_words' => is_string($value) ? $this->short_vs_long_words = \DeepLSDK\Enums\ShortVsLongWordsEnum::from($value) : parent::assignMember($name, $value),
            'simple_words_and_sentences' => is_string($value) ? $this->simple_words_and_sentences = \DeepLSDK\Enums\SimpleWordsAndSentencesEnum::from($value) : parent::assignMember($name, $value),
            'text_position_references' => is_string($value) ? $this->text_position_references = \DeepLSDK\Enums\TextPositionReferencesEnum::from($value) : parent::assignMember($name, $value),
            'tone' => is_string($value) ? $this->tone = \DeepLSDK\Enums\ToneEnum::from($value) : parent::assignMember($name, $value),
            'verbal_vs_nominal_style' => is_string($value) ? $this->verbal_vs_nominal_style = \DeepLSDK\Enums\VerbalVsNominalStyleEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
