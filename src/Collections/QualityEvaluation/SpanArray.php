<?php

declare(strict_types=1);

namespace DeepLSDK\Collections\QualityEvaluation;

/** @extends \TypedArray\TypedArray<\DeepLSDK\DTOs\QualityEvaluation\Span> */
final class SpanArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \DeepLSDK\DTOs\QualityEvaluation\Span::class;
}
