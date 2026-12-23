<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\TranslationMemoryJobResult;

use \SDKRuntime\Models\DTO;

final class Error extends DTO
{
    public string $message;
}
