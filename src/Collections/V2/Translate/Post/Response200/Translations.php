<?php
declare(strict_types=1);

namespace DeepLSDK\Collections\V2\Translate\Post\Response200;

use \DeepLSDK\DTOs\V2\Translate\Post\Response200\Translations\Item;
use \TypedArray\TypedCollection;

final class Translations extends TypedCollection
{
    protected Item $type;
}
