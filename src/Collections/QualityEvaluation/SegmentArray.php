<?php

declare(strict_types=1);

namespace DeepLSDK\Collections\QualityEvaluation;

/** @extends \TypedArray\TypedArray<\DeepLSDK\DTOs\QualityEvaluation\Segment> */
final class SegmentArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \DeepLSDK\DTOs\QualityEvaluation\Segment::class;
}
