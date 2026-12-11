<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Reader Action Required
 *
 * Used by:
 * - ConfiguredRules.Style_and_tone.Reader_action_required
 */
enum ReaderActionRequiredEnum: string
{
    case UseYouMustWhenActionIsRequiredFromReader = 'use_you_must_when_action_is_required_from_reader';
}
