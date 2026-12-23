<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \DeepLSDK\Enums\Status2;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetDocumentStatusResponse200 extends DTO
{
    public int $billed_characters;

    #[Required]
    public string $document_id;

    public string $error_message;

    public int $seconds_remaining;

    #[Required]
    public Status2 $status;
}
