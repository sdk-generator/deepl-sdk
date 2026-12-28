<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DocumentKey extends DTO
{
    #[Required]
    public string $document_key;
}
