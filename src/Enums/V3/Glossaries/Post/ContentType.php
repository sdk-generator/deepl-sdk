<?php
declare(strict_types=1);

namespace DeepLSDK\Enums\V3\Glossaries\Post;

enum ContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXWwwFormUrlencoded = 'application/x-www-form-urlencoded';
}
