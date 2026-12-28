<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\Collections\QualityEvaluationSpanArray;
use \DeepLSDK\Enums\{QualityEvaluationIssueSeverity, QualityEvaluationIssueSubType, QualityEvaluationIssueType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class QualityEvaluationIssue extends DTO
{
    #[Required]
    public string $explanation;

    #[Required]
    public QualityEvaluationIssueSeverity $severity;

    #[Required]
    public QualityEvaluationSpanArray $source_spans;

    #[Required]
    public QualityEvaluationIssueSubType $sub_type;

    #[Required]
    public QualityEvaluationSpanArray $target_spans;

    #[Required]
    public QualityEvaluationIssueType $type;
}
