<?php
declare(strict_types=1);

namespace DeepLSDK\Enums;

enum Type: string
{
    case Accuracy = 'Accuracy';
    case Fluency = 'Fluency';
    case InternalTQEError = 'InternalTQEError';
    case Miscellaneous = 'Miscellaneous';
    case Style = 'Style';
}
