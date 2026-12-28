<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V2\Translate\Post;

use \DeepLSDK\Collections\V2\Translate\Post\Response200\Translations;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Length(min: 1)]
    public Translations $translations;
}
