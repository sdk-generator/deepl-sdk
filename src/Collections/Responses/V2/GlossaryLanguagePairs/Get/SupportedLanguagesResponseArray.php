<?php

declare(strict_types=1);

namespace DeepLSDK\Collections\Responses\V2\GlossaryLanguagePairs\Get;

/** @extends \TypedArray\TypedArray<\DeepLSDK\Responses\V2\GlossaryLanguagePairs\Get\SupportedLanguagesResponse> */
final class SupportedLanguagesResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \DeepLSDK\Responses\V2\GlossaryLanguagePairs\Get\SupportedLanguagesResponse::class;
}
