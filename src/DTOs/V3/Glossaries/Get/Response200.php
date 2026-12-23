<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V3\Glossaries\Get;

use \DeepLSDK\Collections\ListMultilingualGlossariesResponse200Glossaries;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public ListMultilingualGlossariesResponse200Glossaries $glossaries;
}
