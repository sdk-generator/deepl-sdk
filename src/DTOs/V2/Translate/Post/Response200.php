<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V2\Translate\Post;

use \DeepLSDK\Collections\TranslateTextResponse200Translations;
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Items(min: 1)]
    public TranslateTextResponse200Translations $translations;
}
