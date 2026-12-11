<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Personal Vs Impersonal Style
 *
 * Used by:
 * - ConfiguredRules.Style_and_tone.Personal_vs_impersonal_style
 */
enum PersonalVsImpersonalStyleEnum: string
{
    case UseImpersonalStyle = 'use_impersonal_style';
    case UsePersonalStyle = 'use_personal_style';
}
