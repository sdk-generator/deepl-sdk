<?php
declare(strict_types=1);

namespace DeepLSDK\Enums\ConfiguredRules;

enum PunctuationColonBetweenHoursAndMinutesOrChaptersAndVerses: string
{
    case DoNotUseSpaceBeforeOrAfterColon = 'do_not_use_space_before_or_after_colon';
}
