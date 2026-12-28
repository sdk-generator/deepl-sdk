<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\ConfiguredRules;

use \DeepLSDK\Enums\ConfiguredRules\{VocabularyAbbreviations, VocabularyLoanwords};
use \SDKRuntime\Models\DTO;

final class Vocabulary extends DTO
{
    public VocabularyAbbreviations $abbreviations;

    public VocabularyLoanwords $loanwords;
}
