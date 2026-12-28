<?php
declare(strict_types=1);

namespace DeepLSDK\Collections\V3\StyleRules\Post;

use \DeepLSDK\DTOs\V3\StyleRules\Post\CustomInstructions\Item;
use \TypedArray\TypedCollection;

final class CustomInstructions extends TypedCollection
{
    protected Item $type;
}
