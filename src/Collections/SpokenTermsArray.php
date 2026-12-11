<?php

declare(strict_types=1);

namespace DeepLSDK\Collections;

/** @extends \TypedArray\TypedArray<\DeepLSDK\DTOs\SpokenTerms> */
final class SpokenTermsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \DeepLSDK\DTOs\SpokenTerms::class;
}
