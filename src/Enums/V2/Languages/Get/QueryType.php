<?php
declare(strict_types=1);

namespace DeepLSDK\Enums\V2\Languages\Get;

enum QueryType: string
{
    case Source = 'source';
    case Target = 'target';
}
