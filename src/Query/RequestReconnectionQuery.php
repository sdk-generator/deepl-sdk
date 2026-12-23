<?php
declare(strict_types=1);

namespace DeepLSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class RequestReconnectionQuery extends QueryParams
{
    #[Required]
    public string $token;
}
