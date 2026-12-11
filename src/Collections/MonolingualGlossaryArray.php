<?php

declare(strict_types=1);

namespace DeepLSDK\Collections;

/** @extends \TypedArray\TypedArray<\DeepLSDK\DTOs\MonolingualGlossary> */
final class MonolingualGlossaryArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \DeepLSDK\DTOs\MonolingualGlossary::class;
}
