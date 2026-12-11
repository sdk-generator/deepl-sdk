<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for French Verbs Ending In Eler And Eter
 *
 * Used by:
 * - ConfiguredRules.Spelling_and_grammar.French_verbs_ending_in_eler_and_eter
 */
enum FrenchVerbsEndingInElerAndEterEnum: string
{
    case TranscribeOpenESoundByDoublingNextConsonant = 'transcribe_open_e_sound_by_doubling_next_consonant';
    case TranscribeOpenESoundWithGraveAccent = 'transcribe_open_e_sound_with_grave_accent';
}
