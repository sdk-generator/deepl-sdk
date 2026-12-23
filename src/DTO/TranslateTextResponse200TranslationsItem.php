<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \DeepLSDK\Enums\TagHandlingVersion;
use \SDKRuntime\Models\DTO;

final class TranslateTextResponse200TranslationsItem extends DTO
{
    public int $billed_characters;

    public string $detected_source_language;

    public string $model_type_used;

    public TagHandlingVersion $tag_handling_version;

    public string $text;
}
