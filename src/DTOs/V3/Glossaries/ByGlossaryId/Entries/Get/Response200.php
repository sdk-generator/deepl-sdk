<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V3\Glossaries\ByGlossaryId\Entries\Get;

use \DeepLSDK\Collections\MultilingualGlossaryEntriesArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public MultilingualGlossaryEntriesArray $dictionaries;
}
