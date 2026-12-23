<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\Enums\TranslationMemoryTargetLanguage;
use \TypedArray\TypedCollection;

final class TranslationMemoryTargetLanguages extends TypedCollection
{
    protected TranslationMemoryTargetLanguage $type;
}
