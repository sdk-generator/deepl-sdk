<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V2\Write\Rephrase\Post;

use \DeepLSDK\Collections\V2\Write\Rephrase\Post\Response200\Improvements;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Length(min: 1)]
    public Improvements $improvements;
}
