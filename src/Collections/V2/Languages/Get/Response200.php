<?php
declare(strict_types=1);

namespace DeepLSDK\Collections\V2\Languages\Get;

use \DeepLSDK\DTOs\V2\Languages\Get\Response200\Item;
use \TypedArray\TypedCollection;

final class Response200 extends TypedCollection
{
    protected Item $type;
}
