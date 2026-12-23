<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTO\UsageResponseProductsItem;
use \TypedArray\TypedCollection;

final class UsageResponseProducts extends TypedCollection
{
    protected UsageResponseProductsItem $type;
}
