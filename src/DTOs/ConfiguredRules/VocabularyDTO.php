<?php

declare(strict_types=1);

namespace DeepLSDK\DTOs\ConfiguredRules;

final class VocabularyDTO extends \SDKGenerator\Runtime\DTO
{
    /**
     * Formatting options for Abbreviations
     */
    public \DeepLSDK\Enums\Abbreviations\RulesVocabularyEnum $abbreviations;
    /**
     * Formatting options for Loanwords
     */
    public \DeepLSDK\Enums\LoanwordsEnum $loanwords;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'abbreviations' => is_string($value) ? $this->abbreviations = \DeepLSDK\Enums\Abbreviations\RulesVocabularyEnum::from($value) : parent::assignMember($name, $value),
            'loanwords' => is_string($value) ? $this->loanwords = \DeepLSDK\Enums\LoanwordsEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
