<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \DeepLSDK\Collections\GetMultilingualGlossaryEntriesResponse200Dictionaries;
use \SDKRuntime\Models\DTO;

final class GetMultilingualGlossaryEntriesResponse200 extends DTO
{
    public GetMultilingualGlossaryEntriesResponse200Dictionaries $dictionaries;
}
