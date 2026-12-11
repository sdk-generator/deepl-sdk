<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Anglicisms
 *
 * Used by:
 * - ConfiguredRules.Style_and_tone.Anglicisms
 */
enum AnglicismsEnum: string
{
    case AvoidAnglicismsWhenThereIsAFrenchEquivalent = 'avoid_anglicisms_when_there_is_a_french_equivalent';
}
