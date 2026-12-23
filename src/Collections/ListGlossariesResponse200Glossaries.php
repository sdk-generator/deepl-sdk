<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTOs\MonolingualGlossary;
use \TypedArray\TypedCollection;

final class ListGlossariesResponse200Glossaries extends TypedCollection
{
    protected MonolingualGlossary $type;
}
