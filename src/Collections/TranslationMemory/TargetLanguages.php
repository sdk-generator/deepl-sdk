<?php
declare(strict_types=1);

namespace DeepLSDK\Collections\TranslationMemory;

use \DeepLSDK\Enums\TranslationMemoryTargetLanguage;
use \TypedArray\TypedCollection;

final class TargetLanguages extends TypedCollection
{
    protected TranslationMemoryTargetLanguage $type;
}
