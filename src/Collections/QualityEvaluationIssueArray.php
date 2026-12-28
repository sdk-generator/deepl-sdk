<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTOs\QualityEvaluationIssue;
use \TypedArray\TypedCollection;

final class QualityEvaluationIssueArray extends TypedCollection
{
    protected QualityEvaluationIssue $type;
}
