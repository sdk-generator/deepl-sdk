<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\ConfiguredRules;

use \DeepLSDK\Enums\{Abbreviations3, Loanwords};
use \SDKRuntime\Models\DTO;

final class Vocabulary extends DTO
{
    public Abbreviations3 $abbreviations;

    public Loanwords $loanwords;
}
