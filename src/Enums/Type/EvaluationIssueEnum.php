<?php

declare(strict_types=1);

namespace DeepLSDK\Enums\Type;

/**
 * Top-level category of the issue. See [Type and sub-type values](/api-reference/quality-evaluations/poll#type-and-sub-type-values).
 *
 * Used by:
 * - QualityEvaluationIssue.Type
 */
enum EvaluationIssueEnum: string
{
    case Accuracy = 'Accuracy';
    case Fluency = 'Fluency';
    case InternalTQEError = 'InternalTQEError';
    case Miscellaneous = 'Miscellaneous';
    case Style = 'Style';
}
