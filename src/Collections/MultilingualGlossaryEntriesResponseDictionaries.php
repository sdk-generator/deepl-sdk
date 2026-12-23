<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTO\MultilingualGlossaryEntriesInformation;
use \TypedArray\TypedCollection;

final class MultilingualGlossaryEntriesResponseDictionaries extends TypedCollection
{
    protected MultilingualGlossaryEntriesInformation $type;
}
