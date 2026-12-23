<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTOs\V3\Languages\Resources\Get\Response200\Item\Features\Item;
use \TypedArray\TypedCollection;

final class GetLanguageResourcesResponse200ItemFeatures extends TypedCollection
{
    protected Item $type;
}
