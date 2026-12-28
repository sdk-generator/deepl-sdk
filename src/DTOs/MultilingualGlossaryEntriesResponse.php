<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\Collections\MultilingualGlossaryEntriesInformationArray;
use \SDKRuntime\Models\DTO;

final class MultilingualGlossaryEntriesResponse extends DTO
{
    public MultilingualGlossaryEntriesInformationArray $dictionaries;
}
