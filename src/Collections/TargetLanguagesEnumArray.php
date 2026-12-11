<?php

declare(strict_types=1);

namespace DeepLSDK\Collections;

/** @extends \TypedArray\TypedArray<\DeepLSDK\Enums\TargetLanguagesEnum> */
final class TargetLanguagesEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \DeepLSDK\Enums\TargetLanguagesEnum::class;
}
