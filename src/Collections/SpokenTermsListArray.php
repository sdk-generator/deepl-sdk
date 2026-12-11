<?php

declare(strict_types=1);

namespace DeepLSDK\Collections;

/** @extends \TypedArray\TypedArray<\DeepLSDK\DTOs\SpokenTermsList> */
final class SpokenTermsListArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \DeepLSDK\DTOs\SpokenTermsList::class;
}
