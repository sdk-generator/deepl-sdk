<?php

declare(strict_types=1);

namespace DeepLSDK\Collections\UsageResponse;

/** @extends \TypedArray\TypedArray<\DeepLSDK\DTOs\UsageResponse\ProductsDTO> */
final class ProductsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \DeepLSDK\DTOs\UsageResponse\ProductsDTO::class;
}
