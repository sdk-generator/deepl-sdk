<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\Enums\V3\Languages\Get\QueryIncludeModel;
use \TypedArray\TypedCollection;

final class GetLanguagesQueryInclude extends TypedCollection
{
    protected QueryIncludeModel $type;
}
