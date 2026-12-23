<?php
declare(strict_types=1);

namespace DeepLSDK\Enums\V3\SpokenTerms\BySpokenTermsId\TermLists;

enum PutContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXWwwFormUrlencoded = 'application/x-www-form-urlencoded';
}
