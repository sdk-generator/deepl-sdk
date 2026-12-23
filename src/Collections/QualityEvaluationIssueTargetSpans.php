<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTO\QualityEvaluationSpan;
use \TypedArray\TypedCollection;

final class QualityEvaluationIssueTargetSpans extends TypedCollection
{
    protected QualityEvaluationSpan $type;
}
