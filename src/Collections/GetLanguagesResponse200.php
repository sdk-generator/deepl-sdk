<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTOs\V3\Languages\Get\Response200\Item;
use \TypedArray\TypedCollection;

final class GetLanguagesResponse200 extends TypedCollection
{
    protected Item $type;
}
