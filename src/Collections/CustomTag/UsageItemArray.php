<?php

declare(strict_types=1);

namespace DeepLSDK\Collections\CustomTag;

/** @extends \TypedArray\TypedArray<\DeepLSDK\DTOs\CustomTag\UsageItem> */
final class UsageItemArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \DeepLSDK\DTOs\CustomTag\UsageItem::class;
}
