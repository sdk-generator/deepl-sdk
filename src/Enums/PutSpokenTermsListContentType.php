<?php
declare(strict_types=1);

namespace DeepLSDK\Enums;

enum PutSpokenTermsListContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXWwwFormUrlencoded = 'application/x-www-form-urlencoded';
}
