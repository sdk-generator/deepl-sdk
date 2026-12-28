<?php
declare(strict_types=1);

namespace DeepLSDK\Query\V3\SpokenTerms\BySpokenTermsId\TermLists;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Delete extends QueryParams
{
    #[Required]
    public string $lang;
}
