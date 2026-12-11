<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Declarative Endings
 *
 * Used by:
 * - ConfiguredRules.Style_and_tone.Declarative_endings
 */
enum DeclarativeEndingsEnum: string
{
    case MixHapshoAndHaeyoStyles = 'mix_hapsho_and_haeyo_styles';
    case UseHaeStyle = 'use_hae_style';
    case UseHaeyoStyle = 'use_haeyo_style';
    case UseHapshoStyle = 'use_hapsho_style';
    case UseHaraStyle = 'use_hara_style';
}
