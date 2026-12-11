<?php

declare(strict_types=1);

namespace DeepLSDK\Collections;

/** @extends \TypedArray\TypedArray<\DeepLSDK\DTOs\MultilingualGlossary> */
final class MultilingualGlossaryArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \DeepLSDK\DTOs\MultilingualGlossary::class;
}
