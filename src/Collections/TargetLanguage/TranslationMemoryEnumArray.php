<?php

declare(strict_types=1);

namespace DeepLSDK\Collections\TargetLanguage;

/** @extends \TypedArray\TypedArray<\DeepLSDK\Enums\TargetLanguage\TranslationMemoryEnum> */
final class TranslationMemoryEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \DeepLSDK\Enums\TargetLanguage\TranslationMemoryEnum::class;
}
