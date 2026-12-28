<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTOs\KeyUsageItem;
use \TypedArray\TypedCollection;

final class KeyUsageItemArray extends TypedCollection
{
    protected KeyUsageItem $type;
}
