<?php
declare(strict_types=1);

namespace DeepLSDK\Collections\V3\Languages\Get\Query;

use \DeepLSDK\Enums\V3\Languages\Get\QueryIncludeModel;
use \TypedArray\TypedCollection;

final class IncludeModel extends TypedCollection
{
    protected QueryIncludeModel $type;
}
