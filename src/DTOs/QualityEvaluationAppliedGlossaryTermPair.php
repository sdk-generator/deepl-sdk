<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\Collections\QualityEvaluationAppliedGlossaryTermPairRanges;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class QualityEvaluationAppliedGlossaryTermPair extends DTO
{
    #[Required]
    public QualityEvaluationAppliedGlossaryTermPairRanges $ranges;

    #[Required]
    public string $source_term;

    #[Required]
    public string $target_term;
}
