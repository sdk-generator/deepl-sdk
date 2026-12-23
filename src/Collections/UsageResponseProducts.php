<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTOs\UsageResponse\Products\Item;
use \TypedArray\TypedCollection;

final class UsageResponseProducts extends TypedCollection
{
    protected Item $type;
}
