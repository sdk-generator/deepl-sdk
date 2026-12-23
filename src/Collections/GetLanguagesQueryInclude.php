<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\Enums\GetLanguagesQueryIncludeItem;
use \TypedArray\TypedCollection;

final class GetLanguagesQueryInclude extends TypedCollection
{
    protected GetLanguagesQueryIncludeItem $type;
}
