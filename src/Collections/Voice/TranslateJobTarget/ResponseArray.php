<?php

declare(strict_types=1);

namespace DeepLSDK\Collections\Voice\TranslateJobTarget;

/** @extends \TypedArray\TypedArray<\DeepLSDK\DTOs\Voice\TranslateJobTarget\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \DeepLSDK\DTOs\Voice\TranslateJobTarget\Response::class;
}
