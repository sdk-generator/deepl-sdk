<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for I And U With Circumflex Accents
 *
 * Used by:
 * - ConfiguredRules.Spelling_and_grammar.I_and_u_with_circumflex_accents
 */
enum IAndUWithCircumflexAccentsEnum: string
{
    case DoNotUseCircumflexAccentsExceptInVerbsAndToDistinguishHomophones = 'do_not_use_circumflex_accents_except_in_verbs_and_to_distinguish_homophones';
    case UseCircumflexAccents = 'use_circumflex_accents';
}
