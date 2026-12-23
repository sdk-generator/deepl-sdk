<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTO\QualityEvaluationIssue;
use \TypedArray\TypedCollection;

final class QualityEvaluationSegmentErrors extends TypedCollection
{
    protected QualityEvaluationIssue $type;
}
