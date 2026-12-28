<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\DTOs\CreateTranslationMemoryExport\Parameters;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateTranslationMemoryExport extends DTO
{
    #[Required]
    public string $job_id;

    #[Required]
    public Parameters $parameters;
}
