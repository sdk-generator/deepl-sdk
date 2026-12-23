<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \DeepLSDK\Enums\{Abbreviations3, Loanwords};
use \SDKRuntime\Models\DTO;

final class ConfiguredRulesVocabulary extends DTO
{
    public Abbreviations3 $abbreviations;

    public Loanwords $loanwords;
}
