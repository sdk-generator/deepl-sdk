<?php

declare(strict_types=1);

namespace DeepLSDK\Collections\SpokenTerms;

/** @extends \TypedArray\TypedArray<\DeepLSDK\DTOs\SpokenTerms\ListInput> */
final class ListInputArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \DeepLSDK\DTOs\SpokenTerms\ListInput::class;
}
