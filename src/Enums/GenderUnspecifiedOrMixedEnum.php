<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Gender Unspecified Or Mixed
 *
 * Used by:
 * - ConfiguredRules.Style_and_tone.Gender_unspecified_or_mixed
 */
enum GenderUnspecifiedOrMixedEnum: string
{
    case UseBothFeminineAndMasculineForms = 'use_both_feminine_and_masculine_forms';
    case UseFeminineFormOnly = 'use_feminine_form_only';
    case UseInclusiveNounsAndAdjectives = 'use_inclusive_nouns_and_adjectives';
    case UseMasculineFormOnly = 'use_masculine_form_only';
    case UseNeutralNounsAndAdjectives = 'use_neutral_nouns_and_adjectives';
}
