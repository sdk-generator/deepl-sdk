<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTOs\MultilingualGlossaryEntries;
use \TypedArray\TypedCollection;

final class GetMultilingualGlossaryEntriesResponse200Dictionaries extends TypedCollection
{
    protected MultilingualGlossaryEntries $type;
}
