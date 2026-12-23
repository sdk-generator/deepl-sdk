<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTOs\QualityEvaluationSegment;
use \TypedArray\TypedCollection;

final class QualityEvaluationDoneSegments extends TypedCollection
{
    protected QualityEvaluationSegment $type;
}
