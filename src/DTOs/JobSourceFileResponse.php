<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class JobSourceFileResponse extends DTO
{
    #[Required]
    public int $content_length;

    #[Required]
    public string $content_type;

    #[Required]
    public string $name;
}
