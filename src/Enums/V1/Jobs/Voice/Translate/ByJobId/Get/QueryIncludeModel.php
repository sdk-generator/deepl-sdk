<?php
declare(strict_types=1);

namespace DeepLSDK\Enums\V1\Jobs\Voice\Translate\ByJobId\Get;

enum QueryIncludeModel: string
{
    case SignedUrl = 'signed_url';
}
