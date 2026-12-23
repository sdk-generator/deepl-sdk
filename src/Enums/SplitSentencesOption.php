<?php
declare(strict_types=1);

namespace DeepLSDK\Enums;

enum SplitSentencesOption: string
{
    case N0 = '0';
    case N1 = '1';
    case Nonewlines = 'nonewlines';
}
