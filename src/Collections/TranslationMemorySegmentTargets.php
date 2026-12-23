<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTOs\TranslationMemoryTargetSegment;
use \TypedArray\TypedCollection;

final class TranslationMemorySegmentTargets extends TypedCollection
{
    protected TranslationMemoryTargetSegment $type;
}
