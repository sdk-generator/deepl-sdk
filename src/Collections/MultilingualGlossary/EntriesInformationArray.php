<?php

declare(strict_types=1);

namespace DeepLSDK\Collections\MultilingualGlossary;

/** @extends \TypedArray\TypedArray<\DeepLSDK\DTOs\MultilingualGlossary\EntriesInformation> */
final class EntriesInformationArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \DeepLSDK\DTOs\MultilingualGlossary\EntriesInformation::class;
}
