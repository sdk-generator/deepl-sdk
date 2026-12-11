<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Default First Person Pronoun
 *
 * Used by:
 * - ConfiguredRules.Style_and_tone.Default_first_person_pronoun
 */
enum DefaultFirstPersonPronounEnum: string
{
    case DoNotUseFirstPersonPronouns = 'do_not_use_first_person_pronouns';
    case OmitFirstPersonSubjectWhenClearFromContext = 'omit_first_person_subject_when_clear_from_context';
    case UseFirstPersonPronouns = 'use_first_person_pronouns';
}
