<?php
declare(strict_types=1);

namespace DeepLSDK\Enums;

enum Operation: string
{
    case Export = 'export';
    case Import = 'import';
}
