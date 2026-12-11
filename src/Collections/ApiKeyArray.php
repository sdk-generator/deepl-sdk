<?php

declare(strict_types=1);

namespace DeepLSDK\Collections;

/** @extends \TypedArray\TypedArray<\DeepLSDK\DTOs\ApiKey> */
final class ApiKeyArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \DeepLSDK\DTOs\ApiKey::class;
}
