<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V2\Translate\Post\Response200\Translations;

use \DeepLSDK\Enums\V2\Translate\Post\Response200\Translations\ItemTagHandlingVersion;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public int $billed_characters;

    public string $detected_source_language;

    public string $model_type_used;

    public ItemTagHandlingVersion $tag_handling_version;

    public string $text;
}
