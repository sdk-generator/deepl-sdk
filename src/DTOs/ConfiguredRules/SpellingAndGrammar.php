<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\ConfiguredRules;

use \DeepLSDK\Enums\ConfiguredRules\{
    SpellingAndGrammarAbbreviatingFrenchWordNumero, SpellingAndGrammarAbbreviationUsage,
    SpellingAndGrammarAccentsAndCedillas, SpellingAndGrammarAccentsInVerbsConjugatedLikeFrenchWordCeder,
    SpellingAndGrammarAccentsWithSubjectVerbInversion, SpellingAndGrammarActivePassiveVoice, SpellingAndGrammarAllCaps,
    SpellingAndGrammarCompleteSentences, SpellingAndGrammarCompoundNouns, SpellingAndGrammarConjunctions,
    SpellingAndGrammarContractions, SpellingAndGrammarEstablishedLoanwords, SpellingAndGrammarEszett,
    SpellingAndGrammarForeignWordTranslation, SpellingAndGrammarFrenchVerbsEndingInElerAndEter,
    SpellingAndGrammarIAndUWithCircumflexAccents, SpellingAndGrammarInformalAddressPronouns,
    SpellingAndGrammarLatinAbbreviations, SpellingAndGrammarPassiveVoice,
    SpellingAndGrammarPastParticipleOfFrenchWordLaisserFollowedByInfinitive, SpellingAndGrammarPersonalTitles,
    SpellingAndGrammarPluralizingForeignWords, SpellingAndGrammarQuotationModification,
    SpellingAndGrammarSpanishWordSolo, SpellingAndGrammarSpecialCharacters, SpellingAndGrammarSpelledOutNumbers,
    SpellingAndGrammarUmlauts, SpellingAndGrammarUnestablishedLoanwords
};
use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class SpellingAndGrammar extends DTO
{
    public SpellingAndGrammarAbbreviatingFrenchWordNumero $abbreviating_french_word_numero;

    public SpellingAndGrammarAbbreviationUsage $abbreviation_usage;

    public SpellingAndGrammarAccentsAndCedillas $accents_and_cedillas;

    #[Wire('accents_in_verbs_conjugated_like_french_word_céder')]
    public SpellingAndGrammarAccentsInVerbsConjugatedLikeFrenchWordCeder $accents_in_verbs_conjugated_like_french_word_ceder;

    public SpellingAndGrammarAccentsWithSubjectVerbInversion $accents_with_subject_verb_inversion;

    public SpellingAndGrammarActivePassiveVoice $active_passive_voice;

    public SpellingAndGrammarAllCaps $all_caps;

    public SpellingAndGrammarCompleteSentences $complete_sentences;

    public SpellingAndGrammarCompoundNouns $compound_nouns;

    public SpellingAndGrammarConjunctions $conjunctions;

    public SpellingAndGrammarContractions $contractions;

    public SpellingAndGrammarEstablishedLoanwords $established_loanwords;

    public SpellingAndGrammarEszett $eszett;

    public SpellingAndGrammarForeignWordTranslation $foreign_word_translation;

    public SpellingAndGrammarFrenchVerbsEndingInElerAndEter $french_verbs_ending_in_eler_and_eter;

    public SpellingAndGrammarIAndUWithCircumflexAccents $i_and_u_with_circumflex_accents;

    public SpellingAndGrammarInformalAddressPronouns $informal_address_pronouns;

    public SpellingAndGrammarLatinAbbreviations $latin_abbreviations;

    public SpellingAndGrammarPassiveVoice $passive_voice;

    public SpellingAndGrammarPastParticipleOfFrenchWordLaisserFollowedByInfinitive $past_participle_of_french_word_laisser_followed_by_infinitive;

    public SpellingAndGrammarPersonalTitles $personal_titles;

    public SpellingAndGrammarPluralizingForeignWords $pluralizing_foreign_words;

    public SpellingAndGrammarQuotationModification $quotation_modification;

    public SpellingAndGrammarSpanishWordSolo $spanish_word_solo;

    public SpellingAndGrammarSpecialCharacters $special_characters;

    public SpellingAndGrammarSpelledOutNumbers $spelled_out_numbers;

    public SpellingAndGrammarUmlauts $umlauts;

    public SpellingAndGrammarUnestablishedLoanwords $unestablished_loanwords;
}
