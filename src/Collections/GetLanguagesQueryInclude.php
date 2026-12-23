<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\Enums\IncludeModel2;
use \TypedArray\TypedCollection;

final class GetLanguagesQueryInclude extends TypedCollection
{
    protected IncludeModel2 $type;
}
