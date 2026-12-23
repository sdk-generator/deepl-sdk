<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V3\Glossaries\ByGlossaryId\Dictionaries\Delete;

use \SDKRuntime\Models\DTO;

final class Response400 extends DTO
{
    public string $detail;

    public string $message;
}
