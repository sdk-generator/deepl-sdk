<?php

declare(strict_types=1);

namespace DeepLSDK\Collections;

/** @extends \TypedArray\TypedArray<\DeepLSDK\DTOs\TranslationMemory> */
final class TranslationMemoryArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \DeepLSDK\DTOs\TranslationMemory::class;
}
