<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Dash
 *
 * Used by:
 * - ConfiguredRules.Punctuation.Dash
 */
enum DashEnum: string
{
    case UseEmDash = 'use_em_dash';
    case UseHyphen = 'use_hyphen';
    case UseTilde = 'use_tilde';
}
