<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V2\Write\Rephrase\Post\Response200\Improvements;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $detected_source_language;

    public string $target_language;

    public string $text;
}
