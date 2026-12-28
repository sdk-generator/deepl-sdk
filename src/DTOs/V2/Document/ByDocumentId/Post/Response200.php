<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V2\Document\ByDocumentId\Post;

use \DeepLSDK\Enums\V2\Document\ByDocumentId\Post\Response200Status;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $billed_characters;

    #[Required]
    public string $document_id;

    public string $error_message;

    public int $seconds_remaining;

    #[Required]
    public Response200Status $status;
}
