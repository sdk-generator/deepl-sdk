<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTOs\ApiKey;
use \TypedArray\TypedCollection;

final class AdminGetDeveloperKeysResponse200 extends TypedCollection
{
    protected ApiKey $type;
}
