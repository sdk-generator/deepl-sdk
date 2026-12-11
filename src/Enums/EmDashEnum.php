<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Em Dash
 *
 * Used by:
 * - ConfiguredRules.Punctuation.Em_dash
 * - ConfiguredRules.Punctuation.Passage_of_time_and_movement_between_locations
 */
enum EmDashEnum: string
{
    case UseDoubleEmDash = 'use_double_em_dash';
}
