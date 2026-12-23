<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V2\Write\Correct;

use \DeepLSDK\Collections\Strings;
use \DeepLSDK\Enums\TargetLanguageWrite;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public TargetLanguageWrite $target_lang;

    #[Required]
    public Strings $text;
}
