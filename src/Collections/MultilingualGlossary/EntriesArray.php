<?php

declare(strict_types=1);

namespace DeepLSDK\Collections\MultilingualGlossary;

/** @extends \TypedArray\TypedArray<\DeepLSDK\DTOs\MultilingualGlossary\Entries> */
final class EntriesArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \DeepLSDK\DTOs\MultilingualGlossary\Entries::class;
}
