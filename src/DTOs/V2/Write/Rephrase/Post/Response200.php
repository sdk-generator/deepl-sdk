<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V2\Write\Rephrase\Post;

use \DeepLSDK\Collections\RephraseTextResponse200Improvements;
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Items(min: 1)]
    public RephraseTextResponse200Improvements $improvements;
}
