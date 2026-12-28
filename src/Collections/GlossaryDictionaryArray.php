<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTOs\GlossaryDictionary;
use \TypedArray\TypedCollection;

final class GlossaryDictionaryArray extends TypedCollection
{
    protected GlossaryDictionary $type;
}
