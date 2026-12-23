<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTOs\V2\Languages\Get\Response200\Item;
use \TypedArray\TypedCollection;

final class GetLanguagesV2Response200 extends TypedCollection
{
    protected Item $type;
}
