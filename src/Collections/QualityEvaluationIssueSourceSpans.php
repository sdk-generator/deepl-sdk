<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTOs\QualityEvaluationSpan;
use \TypedArray\TypedCollection;

final class QualityEvaluationIssueSourceSpans extends TypedCollection
{
    protected QualityEvaluationSpan $type;
}
