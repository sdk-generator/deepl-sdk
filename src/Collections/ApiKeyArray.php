<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTOs\ApiKey;
use \TypedArray\TypedCollection;

final class ApiKeyArray extends TypedCollection
{
    protected ApiKey $type;
}
