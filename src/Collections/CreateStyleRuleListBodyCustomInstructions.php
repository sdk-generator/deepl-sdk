<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTOs\V3\StyleRules\Post\CustomInstructions\Item;
use \TypedArray\TypedCollection;

final class CreateStyleRuleListBodyCustomInstructions extends TypedCollection
{
    protected Item $type;
}
