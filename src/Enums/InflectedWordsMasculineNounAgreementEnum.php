<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Inflected Words Masculine Noun Agreement
 *
 * Used by:
 * - ConfiguredRules.Style_and_tone.Inflected_words_masculine_noun_agreement
 */
enum InflectedWordsMasculineNounAgreementEnum: string
{
    case PlaceMasculineNounsClosestToInflectedWords = 'place_masculine_nouns_closest_to_inflected_words';
}
