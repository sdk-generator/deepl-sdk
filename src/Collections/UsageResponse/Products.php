<?php
declare(strict_types=1);

namespace DeepLSDK\Collections\UsageResponse;

use \DeepLSDK\DTOs\UsageResponse\Products\Item;
use \TypedArray\TypedCollection;

final class Products extends TypedCollection
{
    protected Item $type;
}
