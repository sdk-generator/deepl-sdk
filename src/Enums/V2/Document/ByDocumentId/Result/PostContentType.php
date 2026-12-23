<?php
declare(strict_types=1);

namespace DeepLSDK\Enums\V2\Document\ByDocumentId\Result;

enum PostContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXWwwFormUrlencoded = 'application/x-www-form-urlencoded';
}
