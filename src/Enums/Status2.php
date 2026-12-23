<?php
declare(strict_types=1);

namespace DeepLSDK\Enums;

enum Status2: string
{
    case Done = 'done';
    case Error = 'error';
    case Queued = 'queued';
    case Translating = 'translating';
}
