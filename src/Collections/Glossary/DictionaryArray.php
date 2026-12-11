<?php

declare(strict_types=1);

namespace DeepLSDK\Collections\Glossary;

/** @extends \TypedArray\TypedArray<\DeepLSDK\DTOs\Glossary\Dictionary> */
final class DictionaryArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \DeepLSDK\DTOs\Glossary\Dictionary::class;
}
