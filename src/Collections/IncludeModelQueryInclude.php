<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\Enums\IncludeModel;
use \TypedArray\TypedCollection;

final class IncludeModelQueryInclude extends TypedCollection
{
    protected IncludeModel $type;
}
