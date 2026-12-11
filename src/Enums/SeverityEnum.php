<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * How serious the issue is. See [Severity values](/api-reference/quality-evaluations/poll#severity-values).
 *
 * Used by:
 * - QualityEvaluationIssue.Severity
 */
enum SeverityEnum: string
{
    case Critical = 'Critical';
    case Major = 'Major';
    case Minor = 'Minor';
}
