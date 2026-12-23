<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \DeepLSDK\Collections\Strings;
use \DeepLSDK\Enums\{TargetLanguageWrite, WritingStyle, WritingTone};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RephraseTextBody extends DTO
{
    public TargetLanguageWrite $target_lang;

    #[Required]
    public Strings $text;

    public WritingTone $tone;

    public WritingStyle $writing_style;
}
