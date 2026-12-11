<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Specify the desired tone for your text.
 * The `prefer_` prefix allows falling back to the default tone if the language does not yet support tones.
 *
 * Used by:
 * - WritingTone
 */
enum WritingToneEnum: string
{
    case Confident = 'confident';
    case Default_ = 'default';
    case Diplomatic = 'diplomatic';
    case Enthusiastic = 'enthusiastic';
    case Friendly = 'friendly';
    case PreferConfident = 'prefer_confident';
    case PreferDiplomatic = 'prefer_diplomatic';
    case PreferEnthusiastic = 'prefer_enthusiastic';
    case PreferFriendly = 'prefer_friendly';
}
