<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\Collections\{QualityEvaluationIssueSourceSpans, QualityEvaluationIssueTargetSpans};
use \DeepLSDK\Enums\{Severity, SubType, Type};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class QualityEvaluationIssue extends DTO
{
    #[Required]
    public string $explanation;

    #[Required]
    public Severity $severity;

    #[Required]
    public QualityEvaluationIssueSourceSpans $source_spans;

    #[Required]
    public SubType $sub_type;

    #[Required]
    public QualityEvaluationIssueTargetSpans $target_spans;

    #[Required]
    public Type $type;
}
