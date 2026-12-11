<?php

declare(strict_types=1);

namespace DeepLSDK\DTOs\V2\Write\Rephrase;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'text',
    ];

    public \DeepLSDK\Enums\TargetLanguageWriteEnum $target_lang;
    /**
     * Text to be improved. Only UTF-8-encoded plain text is supported. Improvements are returned in the same order as they are requested.
     */
    public \TypedArray\StringArray $text;
    public \DeepLSDK\Enums\WritingToneEnum $tone;
    public \DeepLSDK\Enums\WritingStyleEnum $writing_style;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'target_lang' => is_string($value) ? $this->target_lang = \DeepLSDK\Enums\TargetLanguageWriteEnum::from($value) : parent::assignMember($name, $value),
            'text' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->text = $list : parent::assignMember($name, $value),
            'tone' => is_string($value) ? $this->tone = \DeepLSDK\Enums\WritingToneEnum::from($value) : parent::assignMember($name, $value),
            'writing_style' => is_string($value) ? $this->writing_style = \DeepLSDK\Enums\WritingStyleEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
