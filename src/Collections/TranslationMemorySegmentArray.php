<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTOs\TranslationMemorySegment;
use \TypedArray\TypedCollection;

final class TranslationMemorySegmentArray extends TypedCollection
{
    protected TranslationMemorySegment $type;
}
