<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \DeepLSDK\Collections\TranslateTextResponse200Translations;
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class TranslateTextResponse200 extends DTO
{
    #[Items(min: 1)]
    public TranslateTextResponse200Translations $translations;
}
