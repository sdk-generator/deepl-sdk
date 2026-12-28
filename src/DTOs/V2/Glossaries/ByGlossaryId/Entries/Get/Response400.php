<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V2\Glossaries\ByGlossaryId\Entries\Get;

use \SDKRuntime\Models\DTO;

final class Response400 extends DTO
{
    public string $detail;

    public string $message;
}
