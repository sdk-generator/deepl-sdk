<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTOs\V2\Write\Correct\Post\Response200\Improvements\Item;
use \TypedArray\TypedCollection;

final class CorrectTextResponse200Improvements extends TypedCollection
{
    protected Item $type;
}
