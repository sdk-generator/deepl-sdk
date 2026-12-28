<?php
declare(strict_types=1);

namespace DeepLSDK\Query\V3\SpokenTerms\BySpokenTermsId\Entries;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public string $lang;
}
