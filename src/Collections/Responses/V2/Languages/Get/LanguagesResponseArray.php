<?php

declare(strict_types=1);

namespace DeepLSDK\Collections\Responses\V2\Languages\Get;

/** @extends \TypedArray\TypedArray<\DeepLSDK\Responses\V2\Languages\Get\LanguagesResponse> */
final class LanguagesResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \DeepLSDK\Responses\V2\Languages\Get\LanguagesResponse::class;
}
