<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V2\Glossaries\Get;

use \DeepLSDK\Collections\MonolingualGlossaryArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public MonolingualGlossaryArray $glossaries;
}
