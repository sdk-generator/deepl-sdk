<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTO\TranslationMemorySegment;
use \TypedArray\TypedCollection;

final class GetTranslationMemorySegmentsResponse200Segments extends TypedCollection
{
    protected TranslationMemorySegment $type;
}
