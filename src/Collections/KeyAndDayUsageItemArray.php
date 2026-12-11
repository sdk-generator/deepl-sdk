<?php

declare(strict_types=1);

namespace DeepLSDK\Collections;

/** @extends \TypedArray\TypedArray<\DeepLSDK\DTOs\KeyAndDayUsageItem> */
final class KeyAndDayUsageItemArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \DeepLSDK\DTOs\KeyAndDayUsageItem::class;
}
