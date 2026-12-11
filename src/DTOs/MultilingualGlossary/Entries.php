<?php

declare(strict_types=1);

namespace DeepLSDK\DTOs\MultilingualGlossary;

final class Entries extends \SDKGenerator\Runtime\DTO
{
    /**
     * The entries of the glossary. The entries have to be specified in the format provided by the `entries_format` parameter.
     */
    public string $entries;
    public \DeepLSDK\Enums\EntriesFormatEnum $entries_format;
    public \DeepLSDK\Enums\SourceLanguage\GlossaryEnum $source_lang;
    public \DeepLSDK\Enums\TargetLanguage\MultilingualGlossaryEnum $target_lang;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'entries' => is_string($value) ? $this->entries = $value : parent::assignMember($name, $value),
            'entries_format' => is_string($value) ? $this->entries_format = \DeepLSDK\Enums\EntriesFormatEnum::from($value) : parent::assignMember($name, $value),
            'source_lang' => is_string($value) ? $this->source_lang = \DeepLSDK\Enums\SourceLanguage\GlossaryEnum::from($value) : parent::assignMember($name, $value),
            'target_lang' => is_string($value) ? $this->target_lang = \DeepLSDK\Enums\TargetLanguage\MultilingualGlossaryEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
