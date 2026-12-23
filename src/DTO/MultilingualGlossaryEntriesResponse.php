<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \DeepLSDK\Collections\MultilingualGlossaryEntriesResponseDictionaries;
use \SDKRuntime\Models\DTO;

final class MultilingualGlossaryEntriesResponse extends DTO
{
    public MultilingualGlossaryEntriesResponseDictionaries $dictionaries;
}
