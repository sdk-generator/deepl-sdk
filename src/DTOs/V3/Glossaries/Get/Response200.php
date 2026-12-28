<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V3\Glossaries\Get;

use \DeepLSDK\Collections\MultilingualGlossaryArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public MultilingualGlossaryArray $glossaries;
}
