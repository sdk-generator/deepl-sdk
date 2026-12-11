<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Instructions Style
 *
 * Used by:
 * - ConfiguredRules.Style_and_tone.Instructions_style
 */
enum InstructionsStyleEnum: string
{
    case UseImperative = 'use_imperative';
    case UseIndicative = 'use_indicative';
    case UseInfinitive = 'use_infinitive';
    case UseModalVerbs = 'use_modal_verbs';
    case UsePassiveVoice = 'use_passive_voice';
}
