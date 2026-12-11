<?php

declare(strict_types=1);

namespace DeepLSDK\Collections;

/** @extends \TypedArray\TypedArray<\DeepLSDK\DTOs\KeyUsageItem> */
final class KeyUsageItemArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \DeepLSDK\DTOs\KeyUsageItem::class;
}
