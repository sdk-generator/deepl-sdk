<?php

declare(strict_types=1);

namespace DeepLSDK\Collections\Style;

/** @extends \TypedArray\TypedArray<\DeepLSDK\DTOs\Style\Profile> */
final class ProfileArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \DeepLSDK\DTOs\Style\Profile::class;
}
