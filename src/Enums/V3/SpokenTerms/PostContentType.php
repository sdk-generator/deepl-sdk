<?php
declare(strict_types=1);

namespace DeepLSDK\Enums\V3\SpokenTerms;

enum PostContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXWwwFormUrlencoded = 'application/x-www-form-urlencoded';
}
