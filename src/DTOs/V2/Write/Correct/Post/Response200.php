<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V2\Write\Correct\Post;

use \DeepLSDK\Collections\CorrectTextResponse200Improvements;
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Items(min: 1)]
    public CorrectTextResponse200Improvements $improvements;
}
