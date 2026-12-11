<?php

declare(strict_types=1);

namespace DeepLSDK\Collections\Voice\TranslateJobTarget;

/** @extends \TypedArray\TypedArray<\DeepLSDK\DTOs\Voice\TranslateJobTarget\Request> */
final class RequestArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \DeepLSDK\DTOs\Voice\TranslateJobTarget\Request::class;
}
