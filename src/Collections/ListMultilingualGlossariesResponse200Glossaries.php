<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTOs\MultilingualGlossary;
use \TypedArray\TypedCollection;

final class ListMultilingualGlossariesResponse200Glossaries extends TypedCollection
{
    protected MultilingualGlossary $type;
}
