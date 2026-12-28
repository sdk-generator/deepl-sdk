<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTOs\TranslationMemory;
use \TypedArray\TypedCollection;

final class TranslationMemoryArray extends TypedCollection
{
    protected TranslationMemory $type;
}
