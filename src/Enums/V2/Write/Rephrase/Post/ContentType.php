<?php
declare(strict_types=1);

namespace DeepLSDK\Enums\V2\Write\Rephrase\Post;

enum ContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXWwwFormUrlencoded = 'application/x-www-form-urlencoded';
}
