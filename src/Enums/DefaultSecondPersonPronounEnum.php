<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Default Second Person Pronoun
 *
 * Used by:
 * - ConfiguredRules.Style_and_tone.Default_second_person_pronoun
 */
enum DefaultSecondPersonPronounEnum: string
{
    case DoNotUseSecondPersonPronouns = 'do_not_use_second_person_pronouns';
    case UseSecondPersonPronouns = 'use_second_person_pronouns';
}
