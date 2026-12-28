<?php
declare(strict_types=1);

namespace DeepLSDK\Enums\V3\Glossaries\ByGlossaryId\Patch;

enum ContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXWwwFormUrlencoded = 'application/x-www-form-urlencoded';
}
