<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \DeepLSDK\Enums\TagHandlingVersionOption;
use \SDKRuntime\Models\DTO;

final class TranslateTextResponse200TranslationsItem extends DTO
{
    public int $billed_characters;

    public string $detected_source_language;

    public string $model_type_used;

    public TagHandlingVersionOption $tag_handling_version;

    public string $text;
}
