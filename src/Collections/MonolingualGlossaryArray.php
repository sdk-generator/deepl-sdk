<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTOs\MonolingualGlossary;
use \TypedArray\TypedCollection;

final class MonolingualGlossaryArray extends TypedCollection
{
    protected MonolingualGlossary $type;
}
