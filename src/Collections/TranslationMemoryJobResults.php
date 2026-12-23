<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTOs\TranslationMemoryJobResult;
use \TypedArray\TypedCollection;

final class TranslationMemoryJobResults extends TypedCollection
{
    protected TranslationMemoryJobResult $type;
}
