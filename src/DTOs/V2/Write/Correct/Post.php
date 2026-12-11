<?php

declare(strict_types=1);

namespace DeepLSDK\DTOs\V2\Write\Correct;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'text',
    ];

    public \DeepLSDK\Enums\TargetLanguageWriteEnum $target_lang;
    /**
     * Text to be corrected. Only UTF-8-encoded plain text is supported. Corrections are returned in the same order as they are requested.
     */
    public \TypedArray\StringArray $text;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'target_lang' => is_string($value) ? $this->target_lang = \DeepLSDK\Enums\TargetLanguageWriteEnum::from($value) : parent::assignMember($name, $value),
            'text' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->text = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
