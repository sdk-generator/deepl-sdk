<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \DeepLSDK\Collections\Strings;
use \DeepLSDK\Enums\TargetLanguageWrite;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CorrectTextBody extends DTO
{
    public TargetLanguageWrite $target_lang;

    #[Required]
    public Strings $text;
}
