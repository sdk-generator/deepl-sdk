<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTOs\MultilingualGlossaryEntries;
use \TypedArray\TypedCollection;

final class MultilingualGlossaryEntriesArray extends TypedCollection
{
    protected MultilingualGlossaryEntries $type;
}
