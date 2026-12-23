<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \SDKRuntime\Models\DTO;

final class DocumentTranslationError extends DTO
{
    public string $message;
}
