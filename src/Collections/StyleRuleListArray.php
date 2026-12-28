<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTOs\StyleRuleList;
use \TypedArray\TypedCollection;

final class StyleRuleListArray extends TypedCollection
{
    protected StyleRuleList $type;
}
