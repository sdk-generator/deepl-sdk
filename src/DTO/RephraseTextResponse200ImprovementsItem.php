<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \SDKRuntime\Models\DTO;

final class RephraseTextResponse200ImprovementsItem extends DTO
{
    public string $detected_source_language;

    public string $target_language;

    public string $text;
}
