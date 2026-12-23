<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V2\Glossaries\Get;

use \DeepLSDK\Collections\ListGlossariesResponse200Glossaries;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public ListGlossariesResponse200Glossaries $glossaries;
}
