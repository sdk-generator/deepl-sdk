<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Formatting options for Colon Between Hours And Minutes Or Chapters And Verses
 *
 * Used by:
 * - ConfiguredRules.Punctuation.Colon_between_hours_and_minutes_or_chapters_and_verses
 * - ConfiguredRules.Punctuation.Colon_to_replace_versus_or_to
 */
enum ColonBetweenHoursAndMinutesOrChaptersAndVersesEnum: string
{
    case DoNotUseSpaceBeforeOrAfterColon = 'do_not_use_space_before_or_after_colon';
}
