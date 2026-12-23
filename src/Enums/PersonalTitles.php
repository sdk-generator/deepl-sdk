<?php
declare(strict_types=1);

namespace DeepLSDK\Enums;

enum PersonalTitles: string
{
    case Abbreviate = 'abbreviate';
    case DoNotAbbreviate = 'do_not_abbreviate';
}
