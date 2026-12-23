<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTOs\V3\Languages\Get\Response200\Item\Features\Item;
use \TypedArray\TypedMap;

final class GetLanguagesResponse200ItemFeatures extends TypedMap
{
    protected Item $type;
}
