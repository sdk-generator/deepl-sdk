<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\ConfiguredRules;

use \DeepLSDK\Enums\{
    AbbreviatingFrenchWordNumero, AbbreviationUsage, AccentsAndCedillas, AccentsInVerbsConjugatedLikeFrenchWordCeder,
    AccentsWithSubjectVerbInversion, ActivePassiveVoice, AllCaps, CompleteSentences, CompoundNouns, Conjunctions,
    Contractions, EstablishedLoanwords, Eszett, ForeignWordTranslation, FrenchVerbsEndingInElerAndEter,
    IAndUWithCircumflexAccents, InformalAddressPronouns, LatinAbbreviations, PassiveVoice,
    PastParticipleOfFrenchWordLaisserFollowedByInfinitive, PersonalTitles, PluralizingForeignWords,
    QuotationModification, SpanishWordSolo, SpecialCharacters, SpelledOutNumbers, Umlauts, UnestablishedLoanwords
};
use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class SpellingAndGrammar extends DTO
{
    public AbbreviatingFrenchWordNumero $abbreviating_french_word_numero;

    public AbbreviationUsage $abbreviation_usage;

    public AccentsAndCedillas $accents_and_cedillas;

    #[Wire('accents_in_verbs_conjugated_like_french_word_céder')]
    public AccentsInVerbsConjugatedLikeFrenchWordCeder $accents_in_verbs_conjugated_like_french_word_ceder;

    public AccentsWithSubjectVerbInversion $accents_with_subject_verb_inversion;

    public ActivePassiveVoice $active_passive_voice;

    public AllCaps $all_caps;

    public CompleteSentences $complete_sentences;

    public CompoundNouns $compound_nouns;

    public Conjunctions $conjunctions;

    public Contractions $contractions;

    public EstablishedLoanwords $established_loanwords;

    public Eszett $eszett;

    public ForeignWordTranslation $foreign_word_translation;

    public FrenchVerbsEndingInElerAndEter $french_verbs_ending_in_eler_and_eter;

    public IAndUWithCircumflexAccents $i_and_u_with_circumflex_accents;

    public InformalAddressPronouns $informal_address_pronouns;

    public LatinAbbreviations $latin_abbreviations;

    public PassiveVoice $passive_voice;

    public PastParticipleOfFrenchWordLaisserFollowedByInfinitive $past_participle_of_french_word_laisser_followed_by_infinitive;

    public PersonalTitles $personal_titles;

    public PluralizingForeignWords $pluralizing_foreign_words;

    public QuotationModification $quotation_modification;

    public SpanishWordSolo $spanish_word_solo;

    public SpecialCharacters $special_characters;

    public SpelledOutNumbers $spelled_out_numbers;

    public Umlauts $umlauts;

    public UnestablishedLoanwords $unestablished_loanwords;
}
