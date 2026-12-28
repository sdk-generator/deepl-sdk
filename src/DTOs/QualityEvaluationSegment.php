<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\Collections\{QualityEvaluationAppliedGlossaryTermPairArray, QualityEvaluationIssueArray};
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class QualityEvaluationSegment extends DTO
{
    public QualityEvaluationAppliedGlossaryTermPairArray $applied_glossary_term_pairs;

    #[Required]
    public QualityEvaluationIssueArray $errors;

    #[Required]
    public int $segment_index;

    #[Required, Range(min: 0, max: 100)]
    public float $segment_score;

    public string $source;

    public string $target;
}
