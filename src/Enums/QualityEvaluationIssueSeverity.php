<?php
declare(strict_types=1);

namespace DeepLSDK\Enums;

enum QualityEvaluationIssueSeverity: string
{
    case Critical = 'Critical';
    case Major = 'Major';
    case Minor = 'Minor';
}
