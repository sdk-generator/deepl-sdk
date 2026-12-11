<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Verbal Vs Nominal Style
 *
 * Used by:
 * - ConfiguredRules.Style_and_tone.Verbal_vs_nominal_style
 */
enum VerbalVsNominalStyleEnum: string
{
    case UseNominalStyle = 'use_nominal_style';
    case UseVerbalStyle = 'use_verbal_style';
}
