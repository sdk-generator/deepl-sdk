<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \SDKRuntime\Models\DTO;

final class TranslationMemoryJobResultError extends DTO
{
    public string $message;
}
