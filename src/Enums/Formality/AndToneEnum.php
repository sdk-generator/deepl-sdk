<?php

declare(strict_types=1);

namespace DeepLSDK\Enums\Formality;

/**
 * Formatting options for Formality
 *
 * Used by:
 * - ConfiguredRules.Style_and_tone.Formality
 */
enum AndToneEnum: string
{
    case UseCasualTone = 'use_casual_tone';
    case UseFormalTone = 'use_formal_tone';
}
