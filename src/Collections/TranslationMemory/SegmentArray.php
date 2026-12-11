<?php

declare(strict_types=1);

namespace DeepLSDK\Collections\TranslationMemory;

/** @extends \TypedArray\TypedArray<\DeepLSDK\DTOs\TranslationMemory\Segment> */
final class SegmentArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \DeepLSDK\DTOs\TranslationMemory\Segment::class;
}
