<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\TranslationMemoryJobResult;

use \SDKRuntime\Models\DTO;

final class StatusMetadata extends DTO
{
    public string $required_action;
}
