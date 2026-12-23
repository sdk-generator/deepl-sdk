<?php
declare(strict_types=1);

namespace DeepLSDK\Enums;

enum DefaultSecondPersonPronoun: string
{
    case DoNotUseSecondPersonPronouns = 'do_not_use_second_person_pronouns';
    case UseSecondPersonPronouns = 'use_second_person_pronouns';
}
